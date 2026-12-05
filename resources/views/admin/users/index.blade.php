@extends('admin.layout')

@section('title', 'Utilisateurs')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="adm-btn-primary"><x-icon name="plus" size="16" /> Nouveau manager</a>
@endsection

@section('content')
    <div class="mb-5 rounded-2xl border border-ink-100 bg-white p-4 text-sm text-ink-600">
        <p class="flex gap-2"><x-icon name="info" size="17" class="mt-0.5 shrink-0 text-accent" />
            <span>Les <strong>managers</strong> ne voient que les rubriques que vous leur attribuez (demandes, offres, articles…).
            Les <strong>administrateurs</strong> ont accès à tout et gèrent les comptes. Un compte désactivé ne peut plus se connecter.</span></p>
    </div>

    <div class="adm-card divide-y divide-ink-100 overflow-hidden">
        @foreach ($users as $user)
            @php $self = $user->is($me); $locked = $self || $user->isSuperAdmin(); @endphp
            <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center {{ $user->active ? '' : 'bg-ink-50/60' }}">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $user->isAdmin() ? 'bg-ink-900 text-white' : 'bg-accent-soft text-accent-dark' }} font-semibold">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-semibold text-ink-900">{{ $user->name }} @if ($self)<span class="text-xs font-normal text-ink-400">(vous)</span>@endif</p>
                        <span class="adm-pill {{ $user->isAdmin() ? 'bg-ink-900 text-white' : 'bg-sky-50 text-sky-700' }}">{{ $user->roleLabel() }}</span>
                        @unless ($user->active) <span class="adm-pill bg-red-50 text-red-700">Désactivé</span> @endunless
                    </div>
                    <p class="text-sm text-ink-500">{{ $user->email }}
                        · {{ $user->last_login_at ? 'dernière connexion ' . $user->last_login_at->locale('fr')->diffForHumans() : 'jamais connecté' }}</p>
                    @if ($user->isManager())
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @forelse ($user->permissions ?? [] as $permission)
                                <span class="rounded-md bg-ink-100 px-2 py-0.5 text-xs text-ink-700">{{ \App\Models\Admin::permissionLabel($permission) }}</span>
                            @empty
                                <span class="text-xs text-amber-600">Aucune rubrique attribuée</span>
                            @endforelse
                        </div>
                    @endif
                </div>
                <div class="flex shrink-0 gap-2">
                    @if ($self)
                        <a href="{{ route('admin.account') }}" class="adm-btn-ghost !py-1.5"><x-icon name="user" size="14" /> Mon compte</a>
                    @elseif (!$locked)
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="adm-btn-ghost !py-1.5"><x-icon name="pencil" size="14" /> Modifier</a>
                        <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}">
                            @csrf
                            <button class="adm-btn-ghost !py-1.5" title="{{ $user->active ? 'Désactiver' : 'Réactiver' }}"><x-icon :name="$user->active ? 'lock' : 'check'" size="14" /></button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Supprimer définitivement le compte de {{ e($user->name) }} ?')">
                            @csrf @method('DELETE')
                            <button class="adm-btn-ghost !py-1.5 hover:!text-red-600" title="Supprimer"><x-icon name="trash" size="14" /></button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
