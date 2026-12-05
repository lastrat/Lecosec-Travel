@extends('admin.layout')

@section('title', 'Accès non autorisé')

@section('content')
    <div class="adm-card mx-auto max-w-lg px-8 py-14 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-ink-100 text-ink-500"><x-icon name="lock" size="26" /></span>
        <h2 class="mt-5 text-2xl">Cette rubrique ne fait pas partie de vos accès</h2>
        <p class="mt-2 text-sm text-ink-500">Si vous en avez besoin, demandez à un administrateur de l’ajouter à votre compte.</p>
        <a href="{{ route(Auth::guard('admin')->user()->homeRoute()) }}" class="adm-btn-primary mt-7 inline-flex"><x-icon name="arrow-left" size="16" /> Retour à mon espace</a>
    </div>
@endsection
