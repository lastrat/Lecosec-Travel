/**
 * Chatbot : assistant IA (gratuit, côté serveur) avec repli sur la FAQ.
 *
 * - Les suggestions cliquées répondent directement avec la FAQ (instantané, sans IA).
 * - Les questions tapées sont envoyées à POST /assistant (App\Support\ChatAssistant),
 *   qui garde la clé d'API côté serveur et fournit le contexte de l'agence.
 * - Si l'IA n'est pas configurée ou ne répond pas, on cherche la meilleure FAQ
 *   (questions gérées dans l'administration), puis on propose WhatsApp.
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

        async send(text, forced = null) {
            const history = this.messages.slice(1).slice(-6).map((m) => ({ role: m.from, text: m.text }));
            this.messages.push({ from: 'user', text });
            this.typing = true;
            this.scroll();

            let reply = null;
            if (!forced && config.ai) {
                reply = await this.askAi(text, history);
            } else {
                await new Promise((resolve) => setTimeout(resolve, 450));
            }

            if (!reply) {
                const faq = forced || this.resolve(text);
                reply = faq
                    ? { text: faq.answer, action: faq.action }
                    : { text: config.unknown, action: null };
            }

            this.typing = false;
            this.messages.push({
                from: 'bot',
                text: reply.text,
                action: reply.action && config.actions[reply.action] ? reply.action : null,
                whatsapp: true,
            });
            this.scroll();
        },

        /** Réponse de l'assistant IA, ou null (le chatbot se replie alors sur la FAQ). */
        async askAi(message, history) {
            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 25000);
            try {
                const response = await fetch(config.ai.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': config.ai.token, 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ message, history }),
                    signal: controller.signal,
                    credentials: 'same-origin',
                });
                if (!response.ok) return null;
                const data = await response.json();
                return data && data.text ? { text: data.text, action: data.action || null } : null;
            } catch (e) {
                return null;
            } finally {
                clearTimeout(timer);
            }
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
