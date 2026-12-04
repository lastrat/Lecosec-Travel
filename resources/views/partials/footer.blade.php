@php
    $contact = config('travel.contact');
    $legal = config('travel.legal', []);
    $social = array_filter(config('travel.social', []));
    $groups = Site::servicesByCategory();
@endphp

<footer class="bg-ink-950 text-ink-300">
    {{-- Bandeau rendez-vous --}}
    <div class="border-b border-white/10">
        <div class="container flex flex-col gap-6 py-10 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="font-display text-2xl font-bold text-white">{{ __('content.home.contact_title') }}</p>
                <p class="mt-1 text-sm text-ink-300">{{ __('content.hours.text') }} · {{ $contact['address'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('appointment') }}" class="btn-accent !px-6 !py-3"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp !px-6 !py-3"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="container py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" aria-label="{{ config('travel.name') }}"><x-logo :light="true" /></a>
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-ink-300">{{ __('content.description') }}</p>

                <ul class="mt-8 space-y-3 text-sm">
                    @if ($contact['address'])
                        <li class="flex gap-3"><x-icon name="map-pin" :size="17" class="mt-0.5 shrink-0 text-accent" /><span>{{ $contact['address'] }}</span></li>
                    @endif
                    @foreach (Site::phones() as $phone)
                        <li class="flex gap-3"><x-icon name="phone" :size="17" class="mt-0.5 shrink-0 text-accent" /><a href="{{ Site::tel($phone) }}" class="hover:text-white">{{ $phone }}</a></li>
                    @endforeach
                    @if ($contact['email'])
                        <li class="flex gap-3"><x-icon name="mail" :size="17" class="mt-0.5 shrink-0 text-accent" /><a href="mailto:{{ $contact['email'] }}" class="hover:text-white">{{ $contact['email'] }}</a></li>
                    @endif
                    <li class="flex gap-3"><x-icon name="clock" :size="17" class="mt-0.5 shrink-0 text-accent" /><span>{{ __('content.hours.text') }}</span></li>
                </ul>

                @if ($social)
                    <div class="mt-8 flex gap-2">
                        @foreach ($social as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"
                               class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 text-ink-200 transition-colors hover:border-white/40 hover:text-white">
                                <x-icon :name="$network" :size="17" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <nav class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:col-span-8" aria-label="Pied de page">
                @foreach ($groups as $key => $group)
                    <div>
                        <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white">{{ $group['nav'] }}</h2>
                        <ul class="mt-5 space-y-2.5 text-sm">
                            @foreach ($group['items'] as $slug => $service)
                                <li><a href="{{ route('service.show', $slug) }}" class="hover:text-white">{{ $service['nav'] }}</a></li>
                            @endforeach
                            @if ($key === 'immigration')
                                <li><a href="{{ route('eligibility') }}" class="font-medium text-white hover:text-accent">{{ __('ui.nav.eligibility') }}</a></li>
                            @else
                                <li><a href="{{ route('offers') }}" class="font-medium text-white hover:text-accent">{{ __('ui.nav.offers') }}</a></li>
                            @endif
                        </ul>
                    </div>
                @endforeach
                <div>
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white">{{ __('ui.nav.agency') }}</h2>
                    <ul class="mt-5 space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-white">{{ __('ui.nav.agency') }}</a></li>
                        <li><a href="{{ route('team') }}" class="hover:text-white">{{ __('ui.nav.team') }}</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-white">{{ __('ui.nav.blog') }}</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-white">{{ __('ui.nav.faq') }}</a></li>
                        <li><a href="{{ route('appointment') }}" class="hover:text-white">{{ __('ui.nav.appointment') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">{{ __('ui.nav.contact') }}</a></li>
                    </ul>

                    <h2 class="mt-10 font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white">{{ __('content.payment.title') }}</h2>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach (__('content.payment.methods') as $method)
                            <li class="rounded-full border border-white/15 px-3 py-1 text-xs text-ink-200">{{ $method }}</li>
                        @endforeach
                    </ul>
                </div>
            </nav>
        </div>

        <div class="mt-16 flex flex-col gap-4 border-t border-white/10 pt-8 text-xs text-ink-400 lg:flex-row lg:items-start lg:justify-between">
            <div class="space-y-1.5">
                <p>© {{ date('Y') }} {{ config('travel.name') }}. {{ __('ui.labels.rights') }} <span class="mx-1 text-ink-600">·</span> {{ __('ui.labels.general_info') }}</p>
                @if (!empty($legal['company']))
                    <p>{{ $legal['company'] }} · {{ __('ui.labels.rccm') }} {{ $legal['rccm'] }} · {{ __('ui.labels.niu') }} {{ $legal['niu'] }}</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <a href="{{ route('terms') }}" class="hover:text-white">{{ __('ui.labels.terms') }}</a>
                <a href="{{ route('privacy') }}" class="hover:text-white">{{ __('ui.labels.privacy') }}</a>
                <a href="{{ route('cgv') }}" class="hover:text-white">{{ __('ui.labels.cgv') }}</a>
                <span class="flex gap-2" aria-label="{{ __('ui.switch_language') }}">
                    @foreach (Site::locales() as $code => $label)
                        <a href="{{ route('locale.switch', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}" @class(['hover:text-white', 'text-white underline underline-offset-4' => $code === app()->getLocale()])>{{ $label }}</a>
                    @endforeach
                </span>
            </div>
        </div>
    </div>
</footer>
