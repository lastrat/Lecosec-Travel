@php
    $waNumber = Site::whatsappNumber();
    $chatConfig = [
        'locale' => app()->getLocale(),
        'welcome' => __('content.chatbot.welcome'),
        'unknown' => __('content.chatbot.unknown'),
        'faqs' => \App\Models\Faq::items(),
        'actions' => [
            'services' => ['url' => route('services'), 'label' => __('ui.chatbot.actions.services')],
            'appointment' => ['url' => route('appointment'), 'label' => __('ui.chatbot.actions.appointment')],
            'contact' => ['url' => route('contact') . '#demande', 'label' => __('ui.chatbot.actions.contact')],
            'visitor' => ['url' => route('service.show', 'visa-visiteur-canada'), 'label' => __('ui.chatbot.actions.visitor')],
            'eligibility' => ['url' => route('eligibility'), 'label' => __('ui.chatbot.actions.eligibility')],
            'profile' => ['url' => route('service.show', 'analyse-et-evaluation-du-profil'), 'label' => __('ui.chatbot.actions.profile')],
            'study' => ['url' => route('service.show', 'permis-etudes-canada'), 'label' => __('ui.chatbot.actions.study')],
            'tcf' => ['url' => route('service.show', 'tests-de-langue-tcf-tef-dalf'), 'label' => __('ui.chatbot.actions.tcf')],
        ],
        'whatsappBase' => $waNumber ? 'https://wa.me/' . $waNumber : route('contact'),
        'whatsappDefault' => __('ui.whatsapp.default'),
        'whatsappIntro' => __('ui.whatsapp.about', ['subject' => '']),
        // Assistant IA (clé AI_API_KEY dans .env) ; null = FAQ seule.
        'ai' => \App\Support\ChatAssistant::enabled() ? ['url' => route('chatbot.reply'), 'token' => csrf_token()] : null,
    ];
@endphp

<div x-data="chatbot(@js($chatConfig))" class="fixed bottom-5 right-5 z-50 sm:bottom-6 sm:right-6">
    {{-- Panneau --}}
    <section x-cloak x-show="open"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-2"
             class="fixed inset-x-3 bottom-[5.5rem] flex max-h-[min(620px,calc(100dvh-7rem))] flex-col overflow-hidden rounded-3xl border border-line bg-white shadow-soft-lg sm:absolute sm:inset-x-auto sm:bottom-16 sm:right-0 sm:w-[400px]"
             role="dialog" aria-modal="false" aria-labelledby="chatbot-title">
        <header class="flex items-center justify-between gap-3 border-b border-line bg-ink-900 px-5 py-4 text-white">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10"><x-icon name="message-circle" :size="18" /></span>
                <div>
                    <h2 id="chatbot-title" class="font-sans text-sm font-semibold text-white">{{ __('ui.chatbot.title') }}</h2>
                    <p class="text-xs text-ink-300">{{ \App\Support\ChatAssistant::enabled() ? __('ui.chatbot.subtitle_ai') : __('ui.chatbot.subtitle') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button type="button" @click="reset()" class="flex h-9 w-9 items-center justify-center rounded-full text-ink-300 hover:bg-white/10 hover:text-white" title="{{ __('ui.chatbot.reset') }}" aria-label="{{ __('ui.chatbot.reset') }}">
                    <x-icon name="rotate" :size="16" />
                </button>
                <button type="button" @click="toggle()" class="flex h-9 w-9 items-center justify-center rounded-full text-ink-300 hover:bg-white/10 hover:text-white" aria-label="{{ __('ui.chatbot.close') }}">
                    <x-icon name="x" :size="18" />
                </button>
            </div>
        </header>

        <div x-ref="messages" class="flex-1 space-y-3 overflow-y-auto bg-paper/60 px-4 py-5" aria-live="polite">
            <template x-for="(msg, i) in messages" :key="i">
                <div :class="msg.from === 'user' ? 'flex justify-end' : 'flex justify-start'" class="animate-fade-in">
                    <div :class="msg.from === 'user' ? 'bg-ink-900 text-white rounded-2xl rounded-br-md' : 'bg-white text-ink-800 border border-line rounded-2xl rounded-bl-md'"
                         class="max-w-[85%] px-4 py-3 text-[14px] leading-relaxed">
                        <p x-text="msg.text" class="whitespace-pre-line"></p>
                        <div x-show="msg.action || msg.whatsapp" class="mt-3 flex flex-wrap gap-2">
                            <template x-if="msg.action">
                                <a :href="actionUrl(msg.action)" class="inline-flex items-center gap-1.5 rounded-full border border-ink-200 px-3 py-1.5 text-xs font-medium text-ink-900 hover:border-ink-900">
                                    <span x-text="actionLabel(msg.action)"></span>
                                    <x-icon name="arrow-right" :size="13" />
                                </a>
                            </template>
                            <template x-if="msg.whatsapp">
                                <a :href="whatsappUrl()" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-whatsapp px-3 py-1.5 text-xs font-medium text-white hover:brightness-110">
                                    <x-icon name="whatsapp" :size="13" /> {{ __('ui.cta.whatsapp') }}
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
            <div x-show="typing" class="flex gap-1 px-2 py-2" aria-hidden="true">
                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-300"></span>
                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-300 [animation-delay:150ms]"></span>
                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-300 [animation-delay:300ms]"></span>
            </div>
        </div>

        <div class="border-t border-line bg-white px-4 pb-4 pt-3">
            <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-400">{{ __('ui.chatbot.suggestions') }}</p>
            <div class="-mx-1 mb-3 flex gap-2 overflow-x-auto px-1 pb-1">
                <template x-for="faq in faqs.slice(0, 6)" :key="faq.question">
                    <button type="button" @click="ask(faq)" class="shrink-0 rounded-full border border-line px-3 py-1.5 text-xs text-ink-600 transition-colors hover:border-ink-900 hover:text-ink-900" x-text="faq.question"></button>
                </template>
            </div>
            <form @submit.prevent="submit()" class="flex gap-2">
                <label for="chatbot-input" class="sr-only">{{ __('ui.chatbot.placeholder') }}</label>
                <input id="chatbot-input" x-ref="input" x-model="input" type="text" maxlength="300" autocomplete="off"
                       placeholder="{{ __('ui.chatbot.placeholder') }}"
                       class="min-w-0 flex-1 rounded-full border border-line bg-paper px-4 py-2.5 text-sm text-ink-900 placeholder-ink-400 focus:border-ink-900 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                <button type="submit" :disabled="!input.trim()" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ink-900 text-white transition hover:bg-ink-700 disabled:opacity-40" aria-label="{{ __('ui.chatbot.send') }}">
                    <x-icon name="send" :size="16" />
                </button>
            </form>
            <p class="mt-2 text-center text-[11px] text-ink-400">{{ \App\Support\ChatAssistant::enabled() ? __('ui.chatbot.disclaimer_ai') : __('ui.chatbot.disclaimer') }}</p>
        </div>
    </section>

    {{-- Bouton flottant --}}
    <button type="button" @click="toggle()" :aria-expanded="open"
            :aria-label="open ? @js(__('ui.chatbot.close')) : @js(__('ui.chatbot.open'))"
            class="flex h-14 w-14 items-center justify-center rounded-full bg-ink-900 text-white shadow-soft-lg transition hover:bg-ink-700">
        <x-icon name="message-circle" :size="22" x-show="!open" />
        <x-icon name="x" :size="22" x-show="open" x-cloak />
    </button>
</div>
