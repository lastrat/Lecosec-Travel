@php
    $nav = Site::nav();
    $locales = Site::locales();
    $current = app()->getLocale();
    $phones = Site::phones();
    $social = array_filter(config('travel.social', []));
@endphp

{{-- Barre d'information (horaires, téléphones, réseaux) --}}
<div class="hidden bg-ink-950 text-[13px] text-ink-200 md:block">
    <div class="container flex h-10 items-center justify-between gap-6">
        <div class="flex items-center gap-6">
            <span class="flex items-center gap-2"><x-icon name="clock" :size="14" class="text-accent" /> {{ __('content.hours.text') }}</span>
            <span class="hidden items-center gap-2 lg:flex"><x-icon name="map-pin" :size="14" class="text-accent" /> {{ config('travel.contact.address') }}</span>
        </div>
        <div class="flex items-center gap-5">
            @foreach ($phones as $phone)
                <a href="{{ Site::tel($phone) }}" class="flex items-center gap-1.5 hover:text-white"><x-icon name="phone" :size="13" /> {{ $phone }}</a>
            @endforeach
            @if ($social)
                <span class="flex items-center gap-1 border-l border-white/15 pl-4">
                    @foreach ($social as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="flex h-7 w-7 items-center justify-center rounded-full hover:bg-white/10 hover:text-white">
                            <x-icon :name="$network" :size="14" />
                        </a>
                    @endforeach
                </span>
            @endif
        </div>
    </div>
</div>

<header x-data="{ open: null, mobile: false }"
        x-init="$watch('mobile', v => document.documentElement.classList.toggle('overflow-hidden', v))"
        @keydown.escape.window="open = null; mobile = false"
        class="sticky top-0 z-50 border-b border-line">
    {{-- Fond flouté sur un calque à part : un backdrop-filter sur <header> enfermerait le menu mobile (position fixed) dans l'en-tête. --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-white/95 backdrop-blur-md supports-[backdrop-filter]:bg-white/85"></div>
    <div class="container flex h-[76px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ config('travel.name') }} — {{ __('ui.home') }}">
            <x-logo />
        </a>

        {{-- Navigation desktop --}}
        <nav class="hidden xl:block" aria-label="Navigation principale">
            <ul class="flex items-center gap-0.5">
                @foreach ($nav as $item)
                    @php $active = Site::isActive($item['active']); @endphp
                    <li class="relative" @if($item['type'] !== 'link') @mouseenter="open = '{{ $item['key'] }}'" @mouseleave="open = null" @endif>
                        @if ($item['type'] === 'link')
                            <a href="{{ $item['url'] }}" @class(['block rounded-full px-3.5 py-2 text-[15px] font-medium transition-colors', 'text-accent' => $active, 'text-ink-800 hover:text-accent' => !$active]) @if($active) aria-current="page" @endif>{{ $item['label'] }}</a>
                        @else
                            <button type="button"
                                    @click="open = open === '{{ $item['key'] }}' ? null : '{{ $item['key'] }}'"
                                    :aria-expanded="open === '{{ $item['key'] }}'"
                                    aria-controls="menu-{{ $item['key'] }}"
                                    @class(['flex items-center gap-1 rounded-full px-3.5 py-2 text-[15px] font-medium transition-colors', 'text-accent' => $active, 'text-ink-800 hover:text-accent' => !$active])>
                                {{ $item['label'] }}
                                <x-icon name="chevron-down" :size="14" class="transition-transform duration-200" ::class="open === '{{ $item['key'] }}' && 'rotate-180'" />
                            </button>

                            <div id="menu-{{ $item['key'] }}" x-cloak x-show="open === '{{ $item['key'] }}'"
                                 x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute left-0 top-full pt-3">
                                <ul @class(['card p-2 shadow-soft-lg', 'grid w-[560px] grid-cols-2 gap-x-1' => count($item['items']) > 5, 'w-72' => count($item['items']) <= 5])>
                                    @foreach ($item['items'] as $sub)
                                        <li @class(['col-span-2 mt-1 border-t border-line pt-1' => !empty($sub['highlight']) && count($item['items']) > 5])>
                                            <a href="{{ $sub['url'] }}" @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors hover:bg-paper', 'font-semibold text-accent' => !empty($sub['highlight']), 'text-ink-700 hover:text-ink-900' => empty($sub['highlight'])])>
                                                <span @class(['flex h-8 w-8 shrink-0 items-center justify-center rounded-lg', 'bg-accent-soft text-accent' => !empty($sub['highlight']), 'bg-ink-50 text-ink-700' => empty($sub['highlight'])])>
                                                    <x-icon :name="$sub['icon'] ?? 'arrow-right'" :size="16" />
                                                </span>
                                                {{ $sub['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            {{-- Sélecteur de langue --}}
            <div class="hidden items-center rounded-full border border-line p-0.5 text-xs font-semibold sm:flex" role="group" aria-label="{{ __('ui.switch_language') }}">
                @foreach ($locales as $code => $label)
                    <a href="{{ route('locale.switch', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $label }}"
                       @class(['rounded-full px-2.5 py-1.5 uppercase transition-colors', 'bg-ink-900 text-white' => $code === $current, 'text-ink-500 hover:text-ink-900' => $code !== $current])
                       @if($code === $current) aria-current="true" @endif>{{ $code }}</a>
                @endforeach
            </div>

            <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="hidden h-10 w-10 items-center justify-center rounded-full bg-whatsapp text-white transition hover:brightness-110 md:flex" aria-label="WhatsApp" title="WhatsApp">
                <x-icon name="whatsapp" :size="18" />
            </a>
            <a href="{{ route('appointment') }}" class="btn-accent hidden !py-2.5 md:inline-flex">
                <x-icon name="calendar" :size="16" />
                {{ __('ui.cta.appointment') }}
            </a>

            <button type="button" class="flex h-11 w-11 items-center justify-center rounded-full text-ink-900 hover:bg-soft xl:hidden"
                    @click="mobile = !mobile" :aria-expanded="mobile" aria-controls="menu-mobile" aria-label="{{ __('ui.menu') }}">
                <x-icon name="menu" :size="22" x-show="!mobile" />
                <x-icon name="x" :size="22" x-show="mobile" x-cloak />
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div id="menu-mobile" x-cloak x-show="mobile" x-transition.opacity.duration.150ms
         class="fixed inset-x-0 bottom-0 top-[76px] overflow-y-auto bg-white xl:hidden">
        <nav class="container py-6" aria-label="Navigation mobile">
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($nav as $item)
                    <li x-data="{ sub: false }">
                        @if ($item['type'] === 'link')
                            <a href="{{ $item['url'] }}" class="flex items-center justify-between py-4 font-display text-xl font-bold text-ink-900">{{ $item['label'] }}</a>
                        @else
                            <button type="button" @click="sub = !sub" :aria-expanded="sub" class="flex w-full items-center justify-between py-4 font-display text-xl font-bold text-ink-900">
                                {{ $item['label'] }}
                                <x-icon name="plus" :size="20" class="transition-transform" ::class="sub && 'rotate-45'" />
                            </button>
                            <ul x-show="sub" x-transition.opacity.duration.150ms x-cloak class="space-y-1 pb-4">
                                @foreach ($item['items'] as $sub)
                                    <li><a href="{{ $sub['url'] }}" @class(['flex items-center gap-2.5 py-1.5', 'font-semibold text-accent' => !empty($sub['highlight']), 'text-ink-600' => empty($sub['highlight'])])><x-icon :name="$sub['icon'] ?? 'arrow-right'" :size="15" class="shrink-0" /> {{ $sub['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex items-center justify-between">
                <span class="text-sm text-ink-500">{{ __('ui.language') }}</span>
                <div class="flex items-center rounded-full border border-line p-0.5 text-sm font-semibold">
                    @foreach ($locales as $code => $label)
                        <a href="{{ route('locale.switch', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}"
                           @class(['rounded-full px-4 py-2 transition-colors', 'bg-ink-900 text-white' => $code === $current, 'text-ink-500' => $code !== $current])>{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 grid gap-3">
                <a href="{{ route('appointment') }}" class="btn-accent w-full !py-4"><x-icon name="calendar" :size="18" /> {{ __('ui.cta.appointment') }}</a>
                <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp w-full !py-4"><x-icon name="whatsapp" :size="18" /> {{ __('ui.cta.advisor') }}</a>
                @foreach ($phones as $phone)
                    <a href="{{ Site::tel($phone) }}" class="btn-ghost w-full"><x-icon name="phone" :size="16" /> {{ $phone }}</a>
                @endforeach
            </div>
        </nav>
    </div>
</header>
