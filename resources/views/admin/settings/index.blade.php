@extends('admin.layout')

@section('title', 'Coordonnées')

@section('content')
    @php
        $hints = [
            'whatsapp.number' => 'Numéro complet avec l’indicatif pays, sans espace ni « + » (ex. 237671624397). Utilisé par tous les boutons WhatsApp du site.',
            'contact.email' => 'Affiché sur le site (pied de page, page contact).',
            'contact.phone' => 'Affiché tel quel sur le site.',
            'contact.address' => 'Ville ou adresse affichée sur le site.',
            'contact.notify' => 'Adresse qui reçoit une alerte à chaque nouvelle demande (si l’envoi d’e-mails est configuré sur le serveur).',
            'social.facebook' => 'Lien complet de la page (https://…). Laissez vide pour masquer l’icône.',
            'social.instagram' => 'Lien complet du profil (https://…). Laissez vide pour masquer l’icône.',
            'social.linkedin' => 'Lien complet de la page (https://…). Laissez vide pour masquer l’icône.',
        ];
        $icons = ['whatsapp.number' => 'whatsapp', 'contact.email' => 'mail', 'contact.phone' => 'phone', 'contact.address' => 'map-pin', 'contact.notify' => 'inbox', 'social.facebook' => 'facebook', 'social.instagram' => 'instagram', 'social.linkedin' => 'linkedin'];
    @endphp

    <div class="grid gap-6 xl:grid-cols-3">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-card xl:col-span-2">
            @csrf
            <div class="border-b border-ink-100 px-6 py-4">
                <h2 class="font-sans text-base font-semibold">Coordonnées affichées sur le site</h2>
                <p class="text-xs text-ink-400">Laisser un champ tel quel conserve la valeur d’origine définie par le développeur.</p>
            </div>
            <div class="grid gap-5 p-6 sm:grid-cols-2">
                @foreach ($fields as $field)
                    <div class="{{ in_array($field['key'], ['whatsapp.number', 'contact.notify']) ? 'sm:col-span-2' : '' }}">
                        <label for="{{ $field['name'] }}" class="mb-1 flex items-center gap-2 text-sm font-medium text-ink-800">
                            <x-icon :name="$icons[$field['key']] ?? 'info'" size="15" class="{{ $field['key'] === 'whatsapp.number' ? 'text-whatsapp' : 'text-ink-400' }}" />
                            {{ $field['label'] }}
                            @if ($field['value'] !== $field['default'])
                                <span class="adm-pill bg-accent-soft px-1.5 py-0 text-[10px] text-accent-dark">personnalisé</span>
                            @endif
                        </label>
                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $field['value']) }}"
                               type="{{ str_starts_with($field['key'], 'social.') ? 'url' : (str_contains($field['key'], 'email') || $field['key'] === 'contact.notify' ? 'email' : 'text') }}"
                               @if ($field['key'] === 'whatsapp.number') inputmode="numeric" @endif
                               class="adm-input {{ $errors->has($field['name']) ? 'border-red-400' : '' }}">
                        <p class="mt-1 text-xs text-ink-400">{{ $hints[$field['key']] ?? '' }}</p>
                        @if ($field['key'] === 'whatsapp.number' && $field['value'])
                            <a href="{{ Site::whatsapp('Test depuis l’administration') }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-whatsapp hover:underline">Tester le lien WhatsApp <x-icon name="external-link" size="12" /></a>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end border-t border-ink-100 px-6 py-4">
                <button class="adm-btn-primary"><x-icon name="check" size="16" /> Enregistrer les coordonnées</button>
            </div>
        </form>

        <div class="space-y-6">
            <div class="adm-card p-6 text-sm text-ink-600">
                <h2 class="font-sans text-base font-semibold text-ink-900">Où s’affichent ces informations ?</h2>
                <p class="mt-2">En haut et en bas de chaque page, sur la page Contact, dans les boutons WhatsApp et dans l’assistant du site.</p>
                <p class="mt-3">Votre nom et votre mot de passe se modifient dans <a href="{{ route('admin.account') }}" class="font-medium text-accent hover:underline">Mon compte</a>.</p>
            </div>
        </div>
    </div>
@endsection
