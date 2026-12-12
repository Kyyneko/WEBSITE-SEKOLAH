@props(['action', 'value', 'label'])

<form class="admin-list-search" method="GET" action="{{ $action }}" role="search">
    <label class="form-label" for="list-search">{{ $label }}</label>
    <div class="admin-search-controls">
        <input class="form-control" id="list-search" name="q" type="search" value="{{ $value }}" maxlength="100">
        <button class="btn btn-primary" type="submit">Cari</button>
        @if ($value !== '')
            <a class="btn btn-outline-secondary" href="{{ $action }}">Hapus pencarian</a>
        @endif
    </div>
</form>
