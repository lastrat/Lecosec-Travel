{{-- Bandeau cookies : le site n'utilise que des cookies nécessaires. Le choix est mémorisé 6 mois (localStorage). --}}
<div x-data="{
        show: false,
        init() {
            try {
                const saved = JSON.parse(localStorage.getItem('cookie-choice') || 'null');
                this.show = !saved || saved.until < Date.now();
            } catch (e) { this.show = true; }
        },
        choose(value) {
            try { localStorage.setItem('cookie-choice', JSON.stringify({ value, until: Date.now() + 182 * 864e5 })); } catch (e) {}
            this.show = false;
        }
     }"
     x-cloak x-show="show" x-transition.opacity
     class="fixed inset-x-3 bottom-24 z-[45] mx-auto max-w-xl rounded-2xl border border-line bg-white p-5 shadow-soft-lg lg:bottom-6"
     role="region" aria-label="{{ __('ui.cookies.label') }}">
    <p class="text-sm leading-relaxed text-ink-600">
        {{ __('content.cookie_banner.text') }}
        <a href="{{ route('privacy') }}" class="font-medium text-ink-900 underline underline-offset-2 hover:text-accent">{{ __('ui.labels.privacy') }}</a>
    </p>
    <div class="mt-4 flex justify-end gap-2">
        <button type="button" @click="choose('refused')" class="btn-ghost !px-5 !py-2">{{ __('content.cookie_banner.refuse') }}</button>
        <button type="button" @click="choose('accepted')" class="btn-primary !px-5 !py-2">{{ __('content.cookie_banner.accept') }}</button>
    </div>
</div>
