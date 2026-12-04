@extends('admin.auth')

@section('title', 'Connexion')
@section('heading', 'Bon retour.')
@section('subheading', 'Connectez-vous pour accéder au tableau de bord.')

@section('content')
    <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4" x-data="{ show: false }">
        @csrf
        <div>
            <label for="email" class="label">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input-field">
        </div>
        <div>
            <label for="password" class="label">Mot de passe</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="input-field pr-12">
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-400 hover:text-ink-900" :aria-label="show ? 'Masquer' : 'Afficher'"><x-icon name="eye" size="18" /></button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-ink-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-ink-300 text-ink-900 focus:ring-ink-900">
            Rester connecté
        </label>
        <button class="btn-primary w-full">Se connecter <x-icon name="arrow-right" size="16" /></button>
    </form>
    @if (\App\Models\Admin::count() === 0)
        <p class="mt-6 text-center text-sm text-ink-500">Première installation ? <a href="{{ route('admin.register') }}" class="font-medium text-accent hover:underline">Créer le compte administrateur</a></p>
    @endif
@endsection
