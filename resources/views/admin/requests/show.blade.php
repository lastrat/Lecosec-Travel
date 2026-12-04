@extends('admin.layout')

@section('title', $demande->full_name)
@section('breadcrumb')
    <a href="{{ route('admin.demandes') }}" class="hover:text-ink-900">Demandes</a> / N° {{ $demande->id }}
@endsection

@section('actions')
    <a href="{{ $prev ? route('admin.demande.detail', $prev) : '#' }}" class="adm-btn-ghost {{ $prev ? '' : 'pointer-events-none opacity-40' }}" title="Demande précédente"><x-icon name="chevron-left" size="16" /></a>
    <a href="{{ $next ? route('admin.demande.detail', $next) : '#' }}" class="adm-btn-ghost {{ $next ? '' : 'pointer-events-none opacity-40' }}" title="Demande suivante"><x-icon name="chevron-right" size="16" /></a>
@endsection

@section('content')
    @php
        $labels = [
            'context' => 'Sujet / page d’origine', 'depart' => 'Ville de départ', 'destination' => 'Destination',
            'type_trajet' => 'Type de trajet', 'date_aller' => 'Date aller', 'date_retour' => 'Date retour',
            'passagers' => 'Passagers', 'residence' => 'Pays de résidence', 'date_voyage' => 'Date de voyage',
            'voyageurs' => 'Voyageurs', 'type_demande' => 'Type de demande', 'objectif' => 'Objectif',
            'disponibilites' => 'Disponibilités', 'projet' => 'Projet', 'locale' => 'Langue du visiteur',
            'service' => 'Service demandé', 'mode' => 'Rendez-vous', 'rdv_date' => 'Jour souhaité', 'rdv_time' => 'Heure souhaitée',
            'entreprise' => 'Entreprise',
        ];
        $modes = ['bureau' => 'Au bureau (Bonamoussadi)', 'telephone' => 'Par téléphone', 'whatsapp' => 'Sur WhatsApp'];
        $details = collect($demande->service_specific ?? []);
        $wa = Site::normalizePhone($demande->phone, false);
        $firstName = \Illuminate\Support\Str::of($demande->full_name)->before(' ');
        $waMessage = "Bonjour {$firstName}, ici " . config('travel.name') . ". Nous avons bien reçu votre demande « " . $demande->service_label . " ». ";
    @endphp

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            {{-- En-tête --}}
            <div class="adm-card p-6">
                <div class="flex flex-wrap items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-ink-900 font-display text-2xl text-white">{{ mb_strtoupper(mb_substr($demande->full_name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-2xl">{{ $demande->full_name }}</h2>
                            @include('admin.partials.status', ['status' => $demande->status])
                        </div>
                        <p class="mt-1 text-sm text-ink-500">{{ $demande->service_label }} · reçue le {{ $demande->created_at->locale('fr')->isoFormat('D MMMM YYYY [à] HH:mm') }}</p>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap gap-2">
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode($waMessage) }}" target="_blank" rel="noopener" class="adm-btn bg-whatsapp text-white hover:brightness-110"><x-icon name="whatsapp" size="16" /> Répondre sur WhatsApp</a>
                    @endif
                    <a href="mailto:{{ $demande->email }}?subject={{ rawurlencode('Votre demande — ' . config('travel.name')) }}" class="adm-btn-ghost"><x-icon name="mail" size="16" /> Envoyer un e-mail</a>
                    @if ($demande->phone)
                        <a href="tel:{{ Site::normalizePhone($demande->phone) }}" class="adm-btn-ghost"><x-icon name="phone" size="16" /> Appeler</a>
                    @endif
                </div>
            </div>

            {{-- Message --}}
            <div class="adm-card p-6">
                <h3 class="font-sans text-base font-semibold">Message</h3>
                <div class="mt-3 whitespace-pre-line rounded-xl bg-ink-50/70 p-4 text-[15px] leading-relaxed text-ink-800">{{ $demande->message ?: 'Aucun message.' }}</div>
            </div>

            {{-- Détails --}}
            @if ($details->except('locale')->isNotEmpty())
                <div class="adm-card p-6">
                    <h3 class="font-sans text-base font-semibold">Détails de la demande</h3>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        @foreach ($details->except('locale') as $key => $value)
                            <div class="{{ in_array($key, ['context', 'projet', 'objectif', 'service']) ? 'sm:col-span-2' : '' }}">
                                <dt class="adm-label">{{ $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                <dd class="text-sm text-ink-900">
                                    @if ($key === 'rdv_date' && strtotime($value))
                                        <span class="font-semibold">{{ ucfirst(\Illuminate\Support\Carbon::parse($value)->locale('fr')->isoFormat('dddd D MMMM YYYY')) }}</span>
                                    @elseif (in_array($key, ['date_aller', 'date_retour', 'date_voyage']) && strtotime($value))
                                        {{ \Illuminate\Support\Carbon::parse($value)->locale('fr')->isoFormat('D MMMM YYYY') }}
                                    @elseif ($key === 'rdv_time')
                                        <span class="font-semibold">{{ str_replace(':', 'h', $value) }}</span>
                                    @elseif ($key === 'mode')
                                        {{ $modes[$value] ?? $value }}
                                    @elseif ($key === 'service')
                                        {{ __('content.services.' . $value . '.title', [], 'fr') }}
                                    @elseif ($key === 'entreprise')
                                        {{ $value }}
                                    @else
                                        {{ ucfirst(str_replace('-', ' ', $value)) }}
                                    @endif
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif

            {{-- Historique --}}
            <div class="adm-card p-6">
                <h3 class="font-sans text-base font-semibold">Autres demandes de ce contact</h3>
                @forelse ($history as $h)
                    <a href="{{ route('admin.demande.detail', $h->id) }}" class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-ink-100 px-4 py-3 text-sm transition hover:border-ink-300">
                        <span><span class="font-medium text-ink-900">{{ $h->service_label }}</span> <span class="text-ink-400">· {{ $h->created_at->format('d/m/Y') }}</span></span>
                        @include('admin.partials.status', ['status' => $h->status])
                    </a>
                @empty
                    <p class="mt-2 text-sm text-ink-400">C’est la première demande de cette personne.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            {{-- Statut --}}
            <div class="adm-card p-6">
                <h3 class="font-sans text-base font-semibold">Avancement</h3>
                <form method="POST" action="{{ route('admin.demande.status', $demande->id) }}" class="mt-4 space-y-2">
                    @csrf
                    @foreach ($statuses as $key => $label)
                        <button name="status" value="{{ $key }}"
                                class="flex w-full items-center gap-3 rounded-xl border px-4 py-3 text-left text-sm transition {{ $demande->status === $key ? 'border-ink-900 bg-ink-900 text-white' : 'border-ink-100 text-ink-700 hover:border-ink-300' }}">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full border {{ $demande->status === $key ? 'border-white bg-white text-ink-900' : 'border-ink-300' }}">
                                @if ($demande->status === $key)<x-icon name="check" size="12" stroke="3" />@endif
                            </span>
                            {{ $label }}
                        </button>
                    @endforeach
                </form>
            </div>

            {{-- Coordonnées --}}
            <div class="adm-card p-6">
                <h3 class="font-sans text-base font-semibold">Coordonnées</h3>
                <dl class="mt-4 space-y-4 text-sm">
                    <div x-data="{ copied: false }">
                        <dt class="adm-label">E-mail</dt>
                        <dd class="flex items-center justify-between gap-2">
                            <a href="mailto:{{ $demande->email }}" class="truncate text-ink-900 hover:text-accent">{{ $demande->email }}</a>
                            <button type="button" @click="navigator.clipboard.writeText(@js($demande->email)); copied = true; setTimeout(() => copied = false, 1500)" class="shrink-0 text-xs text-ink-400 hover:text-ink-900" x-text="copied ? 'Copié ✓' : 'Copier'"></button>
                        </dd>
                    </div>
                    <div x-data="{ copied: false }">
                        <dt class="adm-label">Téléphone</dt>
                        <dd class="flex items-center justify-between gap-2">
                            <span class="text-ink-900">{{ $demande->phone ?: '—' }} @if ($demande->phone && Site::normalizePhone($demande->phone) !== $demande->phone)<span class="text-xs text-ink-400">({{ Site::normalizePhone($demande->phone) }})</span>@endif</span>
                            @if ($demande->phone)
                                <button type="button" @click="navigator.clipboard.writeText(@js(Site::normalizePhone($demande->phone))); copied = true; setTimeout(() => copied = false, 1500)" class="shrink-0 text-xs text-ink-400 hover:text-ink-900" x-text="copied ? 'Copié ✓' : 'Copier'"></button>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="adm-label">Langue</dt>
                        <dd class="text-ink-900">{{ ($details['locale'] ?? 'fr') === 'en' ? 'Anglais' : 'Français' }}</dd>
                    </div>
                    <div>
                        <dt class="adm-label">Marketing</dt>
                        <dd>
                            @if ($demande->marketing_consent)
                                <span class="adm-pill bg-emerald-50 text-emerald-800"><x-icon name="check" size="12" /> Accepte de recevoir nos offres</span>
                            @else
                                <span class="adm-pill bg-ink-100 text-ink-600">N’a pas donné son accord</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Suppression --}}
            <form method="POST" action="{{ route('admin.demande.destroy', $demande->id) }}" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
                @csrf
                @method('DELETE')
                <button class="adm-btn-danger w-full"><x-icon name="trash" size="16" /> Supprimer la demande</button>
            </form>
        </div>
    </div>
@endsection
