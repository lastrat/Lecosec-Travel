{{-- Carte « Nous trouver » pour l'en-tête des pages Contact et Rendez-vous (données réelles de config/travel.php). --}}
@php
    $contact = config('travel.contact');
    $days = config('travel.hours.days', [1, 2, 3, 4, 5, 6]);
    $dayName = fn (int $iso) => \Illuminate\Support\Str::ucfirst(now()->startOfWeek()->addDays($iso - 1)->locale(app()->getLocale())->isoFormat('dddd'));
    $hours = $days ? $dayName(min($days)) . ' – ' . \Illuminate\Support\Str::lower($dayName(max($days))) : '';
@endphp
<div class="relative ml-auto w-full max-w-[460px]">
    <div class="relative overflow-hidden rounded-[28px] bg-ink-900 p-8 text-white shadow-soft-lg">
        <div aria-hidden="true" class="absolute inset-0 opacity-[0.12]" style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 22px 22px;"></div>
        <div aria-hidden="true" class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-accent/40 blur-3xl"></div>

        <div class="relative">
            <p class="text-[11px] uppercase tracking-[0.18em] text-white/60">{{ __('ui.hero.visit_us') }}</p>
            <p class="mt-1 font-display text-2xl font-bold">{{ config('travel.name') }}</p>

            <dl class="mt-7 space-y-5 text-sm">
                @if ($contact['address'])
                    <div class="flex gap-3">
                        <x-icon name="map-pin" :size="18" class="mt-0.5 shrink-0 text-accent" />
                        <div><dt class="sr-only">{{ __('ui.labels.address') }}</dt><dd class="text-white/90">{{ $contact['address'] }}</dd></div>
                    </div>
                @endif
                @if ($hours)
                    <div class="flex gap-3">
                        <x-icon name="clock" :size="18" class="mt-0.5 shrink-0 text-accent" />
                        <div><dt class="sr-only">{{ __('ui.labels.hours') }}</dt>
                            <dd class="text-white/90">{{ $hours }} · {{ config('travel.hours.open') }} – {{ config('travel.hours.close') }}</dd></div>
                    </div>
                @endif
                @if (Site::phones())
                    <div class="flex gap-3">
                        <x-icon name="phone" :size="18" class="mt-0.5 shrink-0 text-accent" />
                        <div><dt class="sr-only">{{ __('ui.labels.phones') }}</dt>
                            <dd class="space-y-0.5">@foreach (Site::phones() as $phone)<a href="{{ Site::tel($phone) }}" class="block text-white/90 hover:text-white">{{ $phone }}</a>@endforeach</dd></div>
                    </div>
                @endif
            </dl>

            <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="mt-8 flex items-center justify-center gap-2 rounded-full bg-whatsapp px-5 py-3 text-sm font-semibold transition hover:brightness-110">
                <x-icon name="whatsapp" :size="17" /> {{ __('ui.cta.advisor') }}
            </a>
        </div>
    </div>
</div>
