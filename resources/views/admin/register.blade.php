@extends('admin.auth')

@section('title', 'Créer le compte')
@section('heading', 'Premier accès')
@section('subheading', 'Créez le compte administrateur. Cette page se désactive dès qu’un compte existe.')

@section('content')
    <form method="POST" action="{{ route('admin.register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="label">Nom complet</label>
            <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input-field">
        </div>
        <div>
            <label for="email" class="label">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="input-field">
        </div>
        <div>
            <label for="password" class="label">Mot de passe <span class="font-normal text-ink-400">(8 caractères min.)</span></label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="input-field">
        </div>
        <div>
            <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-field">
        </div>
        <button class="btn-primary w-full">Créer le compte <x-icon name="arrow-right" size="16" /></button>
    </form>
@endsection
