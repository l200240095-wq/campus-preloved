@if ($paginator->hasPages())
    <div class="pager">
        @unless ($paginator->onFirstPage())
            <a class="btn btn-outline" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
        @endunless

        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="btn btn-outline" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
        @endif
    </div>
@endif