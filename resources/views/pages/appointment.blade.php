@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@php
    $today = now()->toDateString();
    $success = session('request_success');
    $field = fn (string $name) => ['input-field', 'input-error' => $errors->has($name)];
@endphp

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']" :crumbs="[['label' => __('ui.nav.appointment')]]">
    <x-slot:aside><x-hero-contact /></x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div id="demande" class="scroll-mt-28 lg:col-span-8">
            @if ($success)
                <div class="flex gap-4 rounded-3xl border border-emerald-200 bg-emerald-50 p-8 text-emerald-900" role="status">
                    <x-icon name="check-circle" :size="28" class="shrink-0 text-emerald-700" />
                    <div>
                        <p class="text-lg font-semibold">{{ $page['success_title'] }}</p>
                        <p class="mt-1 leading-relaxed">{{ $page['success'] }}</p>
                        <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-emerald-800 underline underline-offset-4">
                            <x-icon name="whatsapp" :size="15" /> {{ __('ui.cta.whatsapp') }}
                        </a>
                    </div>
                </div>
            @else
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800" role="alert" tabindex="-1" x-data x-init="$el.focus()">
                        <p class="font-semibold">{{ __('ui.form.error_title') }}</p>
                        @if ($errors->has('rate')) <p class="mt-1">{{ $errors->first('rate') }}</p> @endif
                    </div>
                @endif

                <form action="{{ route('demandes.store') }}" method="POST" class="space-y-6" x-data="{ sending: false }" @submit="sending = true">
                    @csrf
                    <input type="hidden" name="service_type" value="rendez-vous">
                    <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- 1. Service --}}
                    <fieldset class="card p-6 md:p-8">
                        <legend class="float-left mb-5 flex w-full items-center gap-3 font-display text-lg font-bold text-ink-900"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent text-sm text-white">1</span> {{ $page['step_service'] }}</legend>
                        <div class="clear-both">
                            <label for="service" class="label">{{ $page['service'] }} <span class="text-accent">*</span></label>
                            <select id="service" name="service" required @class($field('service'))>
                                <option value="">{{ $page['service_placeholder'] }}</option>
                                @foreach ($groups as $group)
                                    <optgroup label="{{ $group['title'] }}">
                                        @foreach ($group['items'] as $slug => $service)
                                            <option value="{{ $slug }}" @selected(old('service', $selected) === $slug)>{{ $service['nav'] }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('service') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </fieldset>

                    {{-- 2. Voyage --}}
                    <fieldset class="card p-6 md:p-8">
                        <legend class="float-left mb-5 flex w-full items-center gap-3 font-display text-lg font-bold text-ink-900"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent text-sm text-white">2</span> {{ $page['step_trip'] }} <span class="text-sm font-normal text-ink-400">({{ __('ui.form.optional') }})</span></legend>
                        <div class="clear-both grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="destination" class="label">{{ $page['destination'] }}</label>
                                <input id="destination" name="destination" type="text" maxlength="255" value="{{ old('destination') }}" placeholder="Canada, Dubaï, Paris…" @class($field('destination'))>
                                @error('destination') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="date_voyage" class="label">{{ $page['date_depart'] }}</label>
                                <input id="date_voyage" name="date_voyage" type="date" min="{{ $today }}" value="{{ old('date_voyage') }}" @class($field('date_voyage'))>
                                @error('date_voyage') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="date_retour" class="label">{{ $page['date_retour'] }}</label>
                                <input id="date_retour" name="date_retour" type="date" min="{{ $today }}" value="{{ old('date_retour') }}" @class($field('date_retour'))>
                                @error('date_retour') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="voyageurs" class="label">{{ $page['voyageurs'] }}</label>
                                <input id="voyageurs" name="voyageurs" type="number" min="1" max="50" value="{{ old('voyageurs', 1) }}" @class($field('voyageurs'))>
                                @error('voyageurs') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- 3. Coordonnées --}}
                    <fieldset class="card p-6 md:p-8">
                        <legend class="float-left mb-5 flex w-full items-center gap-3 font-display text-lg font-bold text-ink-900"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent text-sm text-white">3</span> {{ $page['step_contact'] }}</legend>
                        <div class="clear-both grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="label">{{ __('ui.form.full_name') }} <span class="text-accent">*</span></label>
                                <input id="full_name" name="full_name" type="text" required maxlength="255" autocomplete="name" value="{{ old('full_name') }}" @class($field('full_name'))>
                                @error('full_name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="label">{{ __('ui.form.phone') }} <span class="text-accent">*</span></label>
                                <input id="phone" name="phone" type="tel" required minlength="6" maxlength="50" autocomplete="tel" value="{{ old('phone') }}" placeholder="+237 6XX XXX XXX" @class($field('phone'))>
                                @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="label">{{ __('ui.form.email') }} <span class="text-accent">*</span></label>
                                <input id="email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email') }}" @class($field('email'))>
                                @error('email') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="entreprise" class="label">{{ $page['company'] }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                                <input id="entreprise" name="entreprise" type="text" maxlength="255" autocomplete="organization" value="{{ old('entreprise') }}" @class($field('entreprise'))>
                            </div>
                        </div>
                    </fieldset>

                    {{-- 4. Créneau --}}
                    <fieldset class="card p-6 md:p-8">
                        <legend class="float-left mb-5 flex w-full items-center gap-3 font-display text-lg font-bold text-ink-900"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent text-sm text-white">4</span> {{ $page['step_slot'] }}</legend>
                        <div class="clear-both space-y-5">
                            <div>
                                <p class="label">{{ $page['mode'] }} <span class="text-accent">*</span></p>
                                <div class="grid gap-2 sm:grid-cols-3">
                                    @foreach ($page['modes'] as $value => $label)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="mode" value="{{ $value }}" required class="peer sr-only" @checked(old('mode', 'bureau') === $value)>
                                            <span class="flex h-full items-center justify-center rounded-2xl border border-line px-3 py-3 text-center text-sm text-ink-700 transition peer-checked:border-ink-900 peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('mode') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="rdv_date" class="label">{{ $page['date'] }} <span class="text-accent">*</span></label>
                                    <select id="rdv_date" name="rdv_date" required @class($field('rdv_date'))>
                                        <option value="">{{ $page['date_placeholder'] }}</option>
                                        @foreach ($days as $value => $label)
                                            <option value="{{ $value }}" @selected(old('rdv_date') === $value)>{{ \Illuminate\Support\Str::ucfirst($label) }}</option>
                                        @endforeach
                                    </select>
                                    @error('rdv_date') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="rdv_time" class="label">{{ $page['time'] }} <span class="text-accent">*</span></label>
                                    <select id="rdv_time" name="rdv_time" required @class($field('rdv_time'))>
                                        <option value="">{{ $page['time_placeholder'] }}</option>
                                        @foreach ($slots as $slot)
                                            <option value="{{ $slot }}" @selected(old('rdv_time') === $slot)>{{ str_replace(':', 'h', $slot) }}</option>
                                        @endforeach
                                    </select>
                                    @error('rdv_time') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <p class="flex gap-2 text-sm text-ink-500"><x-icon name="info" :size="16" class="mt-0.5 shrink-0 text-accent" /> {{ $page['slot_hint'] }}</p>
                        </div>
                    </fieldset>

                    <div class="card space-y-5 p-6 md:p-8">
                        <div>
                            <label for="message" class="label">{{ $page['message'] }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                            <textarea id="message" name="message" maxlength="3000" rows="4" placeholder="{{ __('ui.form.message_placeholder') }}" @class(['textarea-field !min-h-[110px]', 'input-error' => $errors->has('message')])>{{ old('message') }}</textarea>
                            @error('message') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <p class="flex gap-2 text-xs leading-relaxed text-ink-500">
                            <x-icon name="shield-check" :size="15" class="mt-px shrink-0 text-ink-400" /> {{ __('ui.form.no_documents') }}
                        </p>

                        <div>
                            <label class="flex items-start gap-3 text-sm leading-relaxed text-ink-600">
                                <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 h-4 w-4 shrink-0 accent-ink-900">
                                <span>{{ __('ui.form.consent') }} <a href="{{ route('privacy') }}" class="text-ink-900 underline underline-offset-2 hover:text-accent">{{ __('ui.form.privacy_link') }}</a>.</span>
                            </label>
                            @error('consent') <p class="field-error">{{ $message }}</p> @enderror
                            <label class="mt-3 flex items-start gap-3 text-sm leading-relaxed text-ink-600">
                                <input type="checkbox" name="marketing" value="1" @checked(old('marketing')) class="mt-0.5 h-4 w-4 shrink-0 accent-ink-900">
                                <span>{{ __('ui.form.marketing') }}</span>
                            </label>
                        </div>

                        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-ink-400">{{ __('ui.form.required_hint') }}</p>
                            <button type="submit" class="btn-accent !px-7 !py-4" :disabled="sending">
                                <span x-show="!sending">{{ $page['submit'] }}</span>
                                <span x-show="sending" x-cloak>{{ __('ui.form.sending') }}</span>
                                <x-icon name="arrow-right" :size="16" />
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>

        <aside class="lg:col-span-4">
            <div class="space-y-5 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-ink-900 p-7 text-white">
                    <p class="font-display text-xl font-bold text-white">{{ $page['direct'] }}</p>
                    <div class="mt-6 grid gap-2.5">
                        <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
                        @foreach (Site::phones() as $phone)
                            <a href="{{ Site::tel($phone) }}" class="btn-outline-light w-full !py-2.5"><x-icon name="phone" :size="15" /> {{ $phone }}</a>
                        @endforeach
                    </div>
                    <ul class="mt-6 space-y-2.5 border-t border-white/10 pt-5 text-sm text-ink-200">
                        <li class="flex gap-2.5"><x-icon name="clock" :size="16" class="mt-0.5 shrink-0 text-accent" /> {{ __('content.hours.text') }}</li>
                        <li class="flex gap-2.5"><x-icon name="map-pin" :size="16" class="mt-0.5 shrink-0 text-accent" /> {{ config('travel.contact.address') }}</li>
                    </ul>
                </div>
                <a href="{{ route('eligibility') }}" class="group flex items-center gap-4 rounded-3xl border border-accent/30 bg-accent-soft p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent text-white"><x-icon name="target" :size="20" /></span>
                    <span class="font-semibold text-ink-900">{{ __('ui.cta.test') }}</span>
                    <x-icon name="arrow-right" :size="16" class="ml-auto text-ink-900 transition-transform group-hover:translate-x-0.5" />
                </a>
            </div>
        </aside>
    </div>
</section>

@endsection
