@extends('admin.layout')

@php
    use App\Models\Admin;
    $isNew = !$user->exists;
    $presets = collect(Admin::PRESETS)->map(fn ($p) => $p[1] ?? Admin::permissionKeys());
@endphp

@section('title', $isNew ? 'Nouveau manager' : $user->name)
@section('breadcrumb')
    <a href="{{ route('admin.users') }}" class="hover:text-ink-900">Utilisateurs</a> / {{ $isNew ? 'Nouveau' : 'Modifier' }}
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.users.store') : route('admin.users.update', $user->id) }}"
      x-data="{ role: @js(old('role', $user->role ?: 'manager')), perms: @js(old('permissions', $user->permissions ?? [])), presets: @js($presets) }"
      class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($isNew) @method('PUT') @endunless

    <div class="space-y-6 xl:col-span-2">
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Identité et connexion</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="adm-label" for="name">Nom <span class="text-accent">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120" class="adm-input @error('name') border-red-400 @enderror">
                </div>
                <div>
                    <label class="adm-label" for="email">E-mail de connexion <span class="text-accent">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="adm-input @error('email') border-red-400 @enderror">
                </div>
                <div>
                    <label class="adm-label" for="password">{{ $isNew ? 'Mot de passe provisoire' : 'Nouveau mot de passe' }} @if ($isNew)<span class="text-accent">*</span>@endif</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" @if ($isNew) required @endif class="adm-input @error('password') border-red-400 @enderror">
                    <p class="mt-1 text-xs text-ink-400">{{ $isNew ? '8 caractères minimum. La personne pourra le changer dans « Mon compte ».' : 'Laisser vide pour ne pas le changer.' }}</p>
                </div>
                <div>
                    <label class="adm-label" for="password_confirmation">Confirmer le mot de passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="adm-input">
                </div>
            </div>
        </div>

        <div class="adm-card p-6" x-show="role === 'manager'">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-sans text-base font-semibold">Tâches autorisées</h2>
                    <p class="text-sm text-ink-500">Cochez ce que ce manager peut faire, ou partez d’un ensemble prêt à l’emploi.</p>
                </div>
                <button type="button" @click="perms = []" class="text-xs font-medium text-ink-500 hover:text-ink-900">Tout décocher</button>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (Admin::PRESETS as $key => [$label])
                    <button type="button" @click="perms = [...presets[@js($key)]]"
                            :class="JSON.stringify([...perms].sort()) === JSON.stringify([...presets[@js($key)]].sort()) ? 'border-ink-900 bg-ink-900 text-white' : 'border-ink-200 text-ink-700 hover:border-ink-400'"
                            class="rounded-full border px-3.5 py-1.5 text-sm transition">{{ $label }}</button>
                @endforeach
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                @foreach (Admin::PERMISSIONS as $group => $items)
                    <fieldset>
                        <legend class="mb-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-400">{{ $group }}</legend>
                        <div class="space-y-2">
                            @foreach ($items as $key => [$label, $hint])
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-ink-100 p-3 text-sm transition hover:border-ink-300" :class="perms.includes(@js($key)) && '!border-ink-900 bg-ink-50/60'">
                                    <input type="checkbox" name="permissions[]" value="{{ $key }}" x-model="perms" @checked(in_array($key, old('permissions', $user->permissions ?? []), true)) class="mt-0.5 h-4 w-4 accent-ink-900">
                                    <span><span class="font-medium text-ink-900">{{ $label }}</span><span class="block text-xs text-ink-500">{{ $hint }}</span></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
            <p class="mt-4 text-xs text-ink-400">« Traiter », « Exporter » ou « Supprimer » des demandes nécessitent aussi « Voir les demandes » pour accéder à la liste.</p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Rôle</h2>
            @foreach (['manager' => 'Accès limité aux tâches cochées.', 'admin' => 'Accès à tout, y compris la gestion des comptes.'] as $value => $hint)
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3 text-sm transition" :class="role === @js($value) ? 'border-ink-900 bg-ink-50/60' : 'border-ink-100'">
                    <input type="radio" name="role" value="{{ $value }}" x-model="role" @checked(old('role', $user->role ?: 'manager') === $value) class="mt-0.5 h-4 w-4 accent-ink-900">
                    <span><span class="font-medium text-ink-900">{{ Admin::ROLES[$value] }}</span><span class="block text-xs text-ink-500">{{ $hint }}</span></span>
                </label>
            @endforeach
            <label class="flex items-center gap-3 rounded-xl border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="active" value="1" @checked(old('active', $isNew ? true : $user->active)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Compte actif</span><span class="block text-xs text-ink-500">Décochez pour bloquer la connexion sans supprimer le compte.</span></span>
            </label>
        </div>

        <button class="adm-btn-primary w-full !py-2.5"><x-icon name="check" size="16" /> {{ $isNew ? 'Créer le compte' : 'Enregistrer' }}</button>
        <a href="{{ route('admin.users') }}" class="adm-btn-ghost w-full justify-center">Annuler</a>
    </div>
</form>
@endsection
