@php
    $styles = [
        'new' => 'bg-accent-soft text-accent-dark',
        'in_progress' => 'bg-amber-50 text-amber-800',
        'treated' => 'bg-emerald-50 text-emerald-800',
    ];
    $dots = ['new' => 'bg-accent', 'in_progress' => 'bg-amber-500', 'treated' => 'bg-emerald-500'];
@endphp
<span class="adm-pill shrink-0 whitespace-nowrap {{ $styles[$status] ?? 'bg-ink-100 text-ink-700' }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $dots[$status] ?? 'bg-ink-400' }}"></span>
    {{ \App\Http\Controllers\Admin\RequestController::STATUSES[$status] ?? $status }}
</span>
