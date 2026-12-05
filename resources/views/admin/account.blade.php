@extends('admin.layout')

@section('title', 'Mon compte')

@section('content')
<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <form method="POST" action="{{ route('admin.account.update') }}" class="adm-card">
            @csrf
            <div class="border-b border-ink-100 px-6 py-4">
                <h2 class="font-sans text-base font-semibold">Mes informations</h2>
            </div>
            <div class="grid gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label class="adm-label" for="name">Nom affiché</label>
                    <input id="name" name="name" value="{{ old('name', $admin->name) }}" required maxlength="120" class="adm-input">
                </div>
                <div>
                    <label class="adm-label" for="email">E-mail de connexion</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required class="adm-input">
                </div>
            </div>
            <div class="flex justify-end border-t border-ink-100 px-6 py-4">
                <button class="adm-btn-primary"><x-icon name="check" size="16" /> Enregistrer</button>
            </div>
        </form>

        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Mes accès</h2>
            <p class="mt-1 text-sm text-ink-500">Rôle : <span class="font-medium text-ink-900">{{ $admin->roleLabel() }}</span></p>
            @if ($admin->isAdmin())
                <p class="mt-3 text-sm text-ink-600">Vous avez accès à toutes les rubriques et vous gérez les comptes des managers.</p>
            @elseif (empty($admin->permissions))
                <p class="mt-3 text-sm text-ink-600">Aucune rubrique ne vous est encore attribuée. Demandez l’accès à un administrateur.</p>
            @else
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($admin->permissions as $permission)
                        <li class="adm-pill bg-ink-100 text-ink-700"><x-icon name="check" size="12" /> {{ \App\Models\Admin::permissionLabel($permission) }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('admin.account.password') }}" class="adm-card h-fit p-6">
        @csrf
        <h2 class="flex items-center gap-2 font-sans text-base font-semibold"><x-icon name="lock" size="16" class="text-ink-400" /> Changer le mot de passe</h2>
        <div class="mt-4 space-y-3">
            <div>
                <label class="adm-label" for="current_password">Mot de passe actuel</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="adm-input">
            </div>
            <div>
                <label class="adm-label" for="password">Nouveau mot de passe</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required class="adm-input">
                <p class="mt-1 text-xs text-ink-400">8 caractères minimum.</p>
            </div>
            <div>
                <label class="adm-label" for="password_confirmation">Confirmer</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="adm-input">
            </div>
        </div>
        @if ($admin->last_login_at)
            <p class="mt-4 text-xs text-ink-400">Dernière connexion : {{ $admin->last_login_at->locale('fr')->isoFormat('D MMMM YYYY [à] HH:mm') }}</p>
        @endif
        <button class="adm-btn-ghost mt-5 w-full">Mettre à jour le mot de passe</button>
    </form>
</div>
@endsection
