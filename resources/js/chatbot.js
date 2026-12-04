/**
 * Chatbot FAQ à scénarios prédéfinis (aucune API payante).
 *
 * Les questions/réponses proviennent de lang/{fr,en}/content.php (clé "faq")
 * et sont injectées par resources/views/partials/chatbot.blade.php.
 *
 * Pour brancher plus tard une API d'IA : remplacer `resolve()` par un appel
 * à une route Laravel (ex. POST /chatbot) qui garde la clé côté serveur,
 * en conservant le repli sur la FAQ et sur WhatsApp.
 */
const normalize = (text) =>
    (text || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/[’']/g, ' ')
        .replace(/[^a-z0-9\s]/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();

const STOP = new Set(['les', 'des', 'une', 'pour', 'vous', 'votre', 'comment', 'quels', 'quel', 'est', 'sur', 'avec', 'the', 'you', 'your', 'how', 'what', 'can', 'and', 'for', 'about', 'pas', 'que', 'qui', 'dans']);

export default function chatbot(config) {
    const storageKey = `ftravel-chat-${config.locale}`;

    return {
        open: false,
        input: '',
        typing: false,
        messages: [],
        faqs: config.faqs,

        init() {
            try {
                const saved = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
                if (saved && Array.isArray(saved.messages)) {
                    this.messages = saved.messages;
                    this.open = !!saved.open;
                }
            } catch (e) { /* stockage indisponible : on repart de zéro */ }

            if (!this.messages.length) this.reset(false);

            this.$watch('messages', () => this.persist());
            this.$watch('open', (value) => {
                this.persist();
                if (value) this.$nextTick(() => { this.scroll(); this.$refs.input?.focus(); });
            });
        },

        persist() {
            try {
                sessionStorage.setItem(storageKey, JSON.stringify({ messages: this.messages.slice(-40), open: this.open }));
            } catch (e) { /* ignore */ }
        },

        reset(focus = true) {
            this.messages = [{ from: 'bot', text: config.welcome }];
            if (focus) this.$nextTick(() => this.$refs.input?.focus());
        },

        toggle() {
            this.open = !this.open;
        },

        ask(faq) {
            this.send(faq.question, faq);
        },

        submit() {
            const text = this.input.trim().slice(0, 300);
            if (!text) return;
            this.input = '';
            this.send(text);
        },

        send(text, forced = null) {
            this.messages.push({ from: 'user', text });
            this.typing = true;
            this.scroll();

            setTimeout(() => {
                const faq = forced || this.resolve(text);
                this.typing = false;

                if (faq) {
                    this.messages.push({
                        from: 'bot',
                        text: faq.answer,
                        action: faq.action && config.actions[faq.action] ? faq.action : null,
                        whatsapp: true,
                    });
                } else {
                    this.messages.push({ from: 'bot', text: config.unknown, whatsapp: true });
                }
                this.scroll();
            }, 450);
        },

        /** Trouve la FAQ la plus pertinente, ou null si aucune n'est fiable. */
        resolve(text) {
            const query = normalize(text);
            const words = query.split(' ').filter((w) => w.length > 2 && !STOP.has(w));
            let best = null;
            let bestScore = 0;

            for (const faq of this.faqs) {
                if (normalize(faq.question) === query) return faq;

                let score = 0;
                for (const keyword of faq.keywords || []) {
                    const k = normalize(keyword);
                    if (k && (` ${query} `).includes(` ${k}`)) score += k.includes(' ') ? 3 : 2;
                }
                const questionWords = normalize(faq.question).split(' ').filter((w) => w.length > 3 && !STOP.has(w));
                for (const word of words) {
                    if (questionWords.includes(word)) score += 1;
                }
                if (score > bestScore) {
                    best = faq;
                    bestScore = score;
                }
            }

            return bestScore >= 2 ? best : null;
        },

        actionUrl(action) {
            return config.actions[action]?.url || '#';
        },

        actionLabel(action) {
            return config.actions[action]?.label || '';
        },

        whatsappUrl() {
            const lastQuestion = [...this.messages].reverse().find((m) => m.from === 'user');
            if (!config.whatsappBase.startsWith('https://wa.me/')) return config.whatsappBase;
            const text = lastQuestion ? `${config.whatsappIntro} ${lastQuestion.text}` : config.whatsappDefault;
            return `${config.whatsappBase}?text=${encodeURIComponent(text)}`;
        },

        scroll() {
            this.$nextTick(() => {
                const el = this.$refs.messages;
                if (el) el.scrollTop = el.scrollHeight;
            });
        },
    };
}
