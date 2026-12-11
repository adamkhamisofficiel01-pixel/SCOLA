@if ($paginator->hasPages())
<div class="pager">
    @if ($paginator->onFirstPage()) <span class="muted">‹ Précédent</span>
    @else <a href="{{ $paginator->previousPageUrl() }}">‹ Précédent</a> @endif

    <span>Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

    @if ($paginator->hasMorePages()) <a href="{{ $paginator->nextPageUrl() }}">Suivant ›</a>
    @else <span class="muted">Suivant ›</span> @endif
</div>
@endif
