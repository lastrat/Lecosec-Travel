@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 text-sm" aria-label="Pagination">
        <p class="text-ink-500">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="adm-btn-ghost pointer-events-none opacity-40"><x-icon name="chevron-left" size="16" /> Précédent</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="adm-btn-ghost"><x-icon name="chevron-left" size="16" /> Précédent</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="adm-btn-ghost">Suivant <x-icon name="chevron-right" size="16" /></a>
            @else
                <span class="adm-btn-ghost pointer-events-none opacity-40">Suivant <x-icon name="chevron-right" size="16" /></span>
            @endif
        </div>
    </nav>
@endif
