@props([
    'type' => 'contact',      // clé de config('travel.request_types')
    'context' => null,        // sujet précis (ex. « Canada — Entrée express »)
    'title' => null,
    'lead' => null,
    'selectable' => false,    // laisser le visiteur choisir le service
    'destination' => null,    // destination préremplie (offres)
])
@php
    $types = config('travel.request_types');
    $type = array_key_exists(old('service_type', $type), $types) ? old('service_type', $type) : 'contact';
    $layout = $types[$type] ?? 'general';
    $today = now()->toDateString();
    $success = session('request_success');
    $notice = match ($layout) {
        'flights' => __('ui.form.flights_notice'),
        'visa' => __('ui.form.visa_notice'),
        'tcf' => __('ui.form.tcf_notice'),
        'trip' => __('ui.form.trip_notice'),
        default => null,
    };
@endphp

<div id="demande" {{ $attributes->merge(['class' => 'scroll-mt-28']) }}>
    @if ($title !== false)
        <h2 class="text-display-md">{{ $title ?? __('ui.labels.request_title') }}</h2>
        <p class="mt-3 text-ink-500">{{ $lead ?? __('ui.labels.request_lead') }}</p>
    @endif

    @if ($success)
        <div class="mt-8 flex gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-900" role="status">
            <x-icon name="check-circle" :size="24" class="shrink-0 text-emerald-700" />
            <div>
                <p class="font-semibold">{{ __('ui.form.success_title') }}</p>
                <p class="mt-1 text-sm leading-relaxed">{{ __('ui.form.success') }}</p>
                <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-emerald-800 underline underline-offset-4">
                    <x-icon name="whatsapp" :size="15" /> {{ __('ui.cta.whatsapp') }}
                </a>
            </div>
        </div>
    @else
        @if ($errors->any())
            <div class="mt-8 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800" role="alert" tabindex="-1" x-data x-init="$el.focus()">
                <p class="font-semibold">{{ __('ui.form.error_title') }}</p>
                @if ($errors->has('rate'))
                    <p class="mt-1">{{ $errors->first('rate') }}</p>
                @endif
            </div>
        @endif

        <form action="{{ route('demandes.store') }}" method="POST" class="mt-8 space-y-5"
              x-data="{ sending: false, trajet: @js(old('type_trajet', 'aller-retour')) }"
              @submit="sending = true">
            @csrf
            <input type="hidden" name="context" value="{{ old('context', $context) }}">

            {{-- Honeypot anti-spam : invisible pour les humains --}}
            <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
            </div>

            @if ($selectable)
                <div>
                    <label for="service_type" class="label">{{ __('ui.form.service') }}</label>
                    {{-- Changer de service recharge la page avec les bons champs --}}
                    <select id="service_type" name="service_type" class="input-field"
                            onchange="window.location = '{{ route('contact') }}?service=' + encodeURIComponent(this.value) + '#demande'">
                        @foreach (array_filter($types, fn ($l) => $l !== 'appointment') as $key => $l)
                            <option value="{{ $key }}" @selected($key === $type)>{{ __('ui.request_types.' . $key) }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="service_type" value="{{ $type }}">
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="full_name" class="label">{{ __('ui.form.full_name') }} <span class="text-accent">*</span></label>
                    <input id="full_name" name="full_name" type="text" required maxlength="255" autocomplete="name" value="{{ old('full_name') }}"
                           @class(['input-field', 'input-error' => $errors->has('full_name')]) @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror>
                    @error('full_name') <p id="full_name-error" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="label">{{ __('ui.form.email') }} <span class="text-accent">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email') }}"
                           @class(['input-field', 'input-error' => $errors->has('email')]) @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="label">{{ __('ui.form.phone') }} <span class="text-accent">*</span></label>
                    <input id="phone" name="phone" type="tel" required minlength="6" maxlength="50" autocomplete="tel" value="{{ old('phone') }}" placeholder="+237 6XX XXX XXX"
                           @class(['input-field', 'input-error' => $errors->has('phone')]) aria-describedby="phone-hint @error('phone') phone-error @enderror">
                    <p id="phone-hint" class="mt-1.5 text-xs text-ink-400">{{ __('ui.form.phone_hint') }}</p>
                    @error('phone') <p id="phone-error" class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Champs propres au service --}}
            @if ($layout === 'immigration')
                <div>
                    <label for="projet" class="label">{{ __('ui.form.projet') }} <span class="text-accent">*</span></label>
                    <select id="projet" name="projet" required @class(['input-field', 'input-error' => $errors->has('projet')])>
                        <option value="">{{ __('ui.form.select') }}</option>
                        @foreach (__('ui.form.projets') as $value => $label)
                            <option value="{{ $value }}" @selected(old('projet') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('projet') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            @elseif ($layout === 'flights')
                <fieldset>
                    <legend class="label">{{ __('ui.form.type_trajet') }} <span class="text-accent">*</span></legend>
                    <div class="inline-flex rounded-full border border-line bg-white p-1">
                        @foreach (__('ui.form.trajet') as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="type_trajet" value="{{ $value }}" x-model="trajet" class="peer sr-only" required @checked(old('type_trajet', 'aller-retour') === $value)>
                                <span class="block rounded-full px-4 py-2 text-sm text-ink-600 transition peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('type_trajet') <p class="field-error">{{ $message }}</p> @enderror
                </fieldset>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="depart" class="label">{{ __('ui.form.depart') }} <span class="text-accent">*</span></label>
                        <input id="depart" name="depart" type="text" required maxlength="255" value="{{ old('depart') }}" @class(['input-field', 'input-error' => $errors->has('depart')])>
                        @error('depart') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="destination" class="label">{{ __('ui.form.destination') }} <span class="text-accent">*</span></label>
                        <input id="destination" name="destination" type="text" required maxlength="255" value="{{ old('destination') }}" @class(['input-field', 'input-error' => $errors->has('destination')])>
                        @error('destination') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="date_aller" class="label">{{ __('ui.form.date_aller') }} <span class="text-accent">*</span></label>
                        <input id="date_aller" name="date_aller" type="date" required min="{{ $today }}" value="{{ old('date_aller') }}" @class(['input-field', 'input-error' => $errors->has('date_aller')])>
                        @error('date_aller') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div x-show="trajet === 'aller-retour'">
                        <label for="date_retour" class="label">{{ __('ui.form.date_retour') }} <span class="text-accent">*</span></label>
                        <input id="date_retour" name="date_retour" type="date" min="{{ $today }}" value="{{ old('date_retour') }}" :required="trajet === 'aller-retour'" :disabled="trajet !== 'aller-retour'" @class(['input-field', 'input-error' => $errors->has('date_retour')])>
                        @error('date_retour') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="passagers" class="label">{{ __('ui.form.passagers') }} <span class="text-accent">*</span></label>
                        <input id="passagers" name="passagers" type="number" required min="1" max="20" value="{{ old('passagers', 1) }}" @class(['input-field', 'input-error' => $errors->has('passagers')])>
                        @error('passagers') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            @elseif ($layout === 'visa')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="destination" class="label">{{ __('ui.form.visa_destination') }} <span class="text-accent">*</span></label>
                        <input id="destination" name="destination" type="text" required maxlength="255" value="{{ old('destination') }}" @class(['input-field', 'input-error' => $errors->has('destination')])>
                        @error('destination') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="residence" class="label">{{ __('ui.form.residence') }} <span class="text-accent">*</span></label>
                        <input id="residence" name="residence" type="text" required maxlength="255" autocomplete="country-name" value="{{ old('residence') }}" @class(['input-field', 'input-error' => $errors->has('residence')])>
                        @error('residence') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="date_voyage" class="label">{{ __('ui.form.date_voyage') }} <span class="text-accent">*</span></label>
                        <input id="date_voyage" name="date_voyage" type="date" required min="{{ $today }}" value="{{ old('date_voyage') }}" @class(['input-field', 'input-error' => $errors->has('date_voyage')])>
                        @error('date_voyage') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="voyageurs" class="label">{{ __('ui.form.voyageurs') }} <span class="text-accent">*</span></label>
                        <input id="voyageurs" name="voyageurs" type="number" required min="1" max="20" value="{{ old('voyageurs', 1) }}" @class(['input-field', 'input-error' => $errors->has('voyageurs')])>
                        @error('voyageurs') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            @elseif ($layout === 'trip')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="destination" class="label">{{ __('ui.form.destination') }} <span class="text-accent">*</span></label>
                        <input id="destination" name="destination" type="text" required maxlength="255" value="{{ old('destination', $destination) }}" @class(['input-field', 'input-error' => $errors->has('destination')])>
                        @error('destination') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="date_voyage" class="label">{{ __('ui.form.date_voyage') }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                        <input id="date_voyage" name="date_voyage" type="date" min="{{ $today }}" value="{{ old('date_voyage') }}" @class(['input-field', 'input-error' => $errors->has('date_voyage')])>
                        @error('date_voyage') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="date_retour" class="label">{{ __('ui.form.date_retour') }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                        <input id="date_retour" name="date_retour" type="date" min="{{ $today }}" value="{{ old('date_retour') }}" @class(['input-field', 'input-error' => $errors->has('date_retour')])>
                        @error('date_retour') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="voyageurs" class="label">{{ __('ui.form.voyageurs') }} <span class="text-accent">*</span></label>
                        <input id="voyageurs" name="voyageurs" type="number" required min="1" max="50" value="{{ old('voyageurs', 1) }}" @class(['input-field', 'input-error' => $errors->has('voyageurs')])>
                        @error('voyageurs') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            @elseif ($layout === 'tcf')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type_demande" class="label">{{ __('ui.form.type_demande') }} <span class="text-accent">*</span></label>
                        <select id="type_demande" name="type_demande" required @class(['input-field', 'input-error' => $errors->has('type_demande')])>
                            <option value="">{{ __('ui.form.select') }}</option>
                            @foreach (__('ui.form.types_tcf') as $value => $label)
                                <option value="{{ $value }}" @selected(old('type_demande') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type_demande') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="objectif" class="label">{{ __('ui.form.objectif') }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                        <input id="objectif" name="objectif" type="text" maxlength="255" value="{{ old('objectif') }}" placeholder="{{ __('ui.form.objectif_placeholder') }}" class="input-field">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="disponibilites" class="label">{{ __('ui.form.disponibilites') }} <span class="text-accent">*</span></label>
                        <input id="disponibilites" name="disponibilites" type="text" required maxlength="500" value="{{ old('disponibilites') }}" placeholder="{{ __('ui.form.disponibilites_placeholder') }}" @class(['input-field', 'input-error' => $errors->has('disponibilites')])>
                        @error('disponibilites') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            <div>
                @if (in_array($layout, ['flights', 'trip'], true))
                    <label for="message" class="label">{{ __('ui.form.comment') }} <span class="font-normal text-ink-400">({{ __('ui.form.optional') }})</span></label>
                    <textarea id="message" name="message" maxlength="3000" rows="3" placeholder="{{ __('ui.form.comment_placeholder') }}" @class(['textarea-field !min-h-[100px]', 'input-error' => $errors->has('message')])>{{ old('message') }}</textarea>
                @else
                    <label for="message" class="label">{{ __('ui.form.message') }} <span class="text-accent">*</span></label>
                    <textarea id="message" name="message" required maxlength="3000" rows="5" placeholder="{{ __('ui.form.message_placeholder') }}" @class(['textarea-field', 'input-error' => $errors->has('message')])>{{ old('message') }}</textarea>
                @endif
                @error('message') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <p class="flex gap-2 text-xs leading-relaxed text-ink-500">
                <x-icon name="shield-check" :size="15" class="mt-px shrink-0 text-ink-400" />
                <span>{{ __('ui.form.no_documents') }} @if ($notice) {{ $notice }} @endif</span>
            </p>

            <div>
                <label class="flex items-start gap-3 text-sm leading-relaxed text-ink-600">
                    <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
                           class="mt-0.5 h-4 w-4 shrink-0 accent-ink-900">
                    <span>{{ __('ui.form.consent') }} <a href="{{ route('privacy') }}" class="text-ink-900 underline underline-offset-2 hover:text-accent">{{ __('ui.form.privacy_link') }}</a>.</span>
                </label>
                @error('consent') <p class="field-error">{{ $message }}</p> @enderror
                <label class="mt-3 flex items-start gap-3 text-sm leading-relaxed text-ink-600">
                    <input type="checkbox" name="marketing" value="1" @checked(old('marketing'))
                           class="mt-0.5 h-4 w-4 shrink-0 accent-ink-900">
                    <span>{{ __('ui.form.marketing') }}</span>
                </label>
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-ink-400">{{ __('ui.form.required_hint') }}</p>
                <button type="submit" class="btn-primary !px-7 !py-3.5" :disabled="sending">
                    <span x-show="!sending">{{ __('ui.form.submit') }}</span>
                    <span x-show="sending" x-cloak>{{ __('ui.form.sending') }}</span>
                    <x-icon name="arrow-right" :size="16" />
                </button>
            </div>
        </form>
    @endif
</div>
