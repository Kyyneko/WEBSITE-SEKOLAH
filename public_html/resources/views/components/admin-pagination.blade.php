@props(['items'])

@if ($items->hasPages())
    <nav aria-label="Halaman daftar" class="admin-pagination">
        <span>Halaman {{ $items->currentPage() }}</span>
        <div class="d-flex gap-2 flex-wrap">
            @if ($items->previousPageUrl())
                <a class="btn btn-outline-primary btn-sm" rel="prev" href="{{ $items->previousPageUrl() }}">Sebelumnya</a>
            @endif
            @if ($items->nextPageUrl())
                <a class="btn btn-outline-primary btn-sm" rel="next" href="{{ $items->nextPageUrl() }}">Berikutnya</a>
            @endif
        </div>
    </nav>
@endif
