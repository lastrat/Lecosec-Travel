{{-- Sous-navigation de la rubrique Demandes --}}
<div class="mb-6 inline-flex rounded-xl border border-ink-100 bg-white p-1 text-sm shadow-sm">
    @foreach ([['admin.demandes', 'inbox', 'Liste des demandes'], ['admin.demandes.stats', 'bar-chart', 'Statistiques']] as [$route, $icon, $label])
        <a href="{{ route($route) }}" @class([
            'flex items-center gap-2 rounded-lg px-4 py-2 font-medium transition',
            'bg-ink-900 text-white' => request()->routeIs($route),
            'text-ink-500 hover:text-ink-900' => !request()->routeIs($route),
        ])><x-icon :name="$icon" size="16" /> {{ $label }}</a>
    @endforeach
</div>
