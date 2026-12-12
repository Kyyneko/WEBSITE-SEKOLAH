@php
    $groups = [
        'Menu utama' => [
            ['dashboard', 'dashboard', 'fa-house', 'Ringkasan'],
            ['perangkat', 'perangkat', 'fa-folder-open', 'Dokumen Pembelajaran'],
            ['articles.index', 'articles.*', 'fa-newspaper', 'Artikel & Berita'],
        ],
    ];

    if (auth()->user()->role === 'admin') {
        $groups += [
            'Isi situs sekolah' => [
                ['ads.index', 'ads.*', 'fa-bullhorn', 'Pengumuman'],
                ['gallery.index', 'gallery.*', 'fa-images', 'Galeri Foto'],
                ['facilities.index', 'facilities.*', 'fa-building', 'Fasilitas'],
                ['achievements.index', 'achievements.*', 'fa-trophy', 'Prestasi'],
                ['former-principals.index', 'former-principals.*', 'fa-history', 'Riwayat Kepala Sekolah'],
            ],
            'Data sekolah' => [
                ['users.index', 'users.*', 'fa-users', 'Pengguna'],
                ['subjects.index', 'subjects.*', 'fa-book', 'Mata Pelajaran'],
                ['organisasi.index', 'organisasi.*', 'fa-sitemap', 'Organisasi & Ekskul'],
                ['settings.edit', 'settings.*', 'fa-sliders', 'Pengaturan Sekolah'],
            ],
        ];
    }
@endphp

<aside class="dash-sidebar" id="dashSidebar" aria-labelledby="dash-sidebar-title">
    <div class="dash-sidebar-header">
        <img src="{{ asset('image/Logo.png') }}" alt="">
        <div class="dash-sidebar-brand">
            <div class="dash-sidebar-brand-name" id="dash-sidebar-title">SMPN 14 Bulukumba</div>
            <div class="dash-sidebar-brand-sub">Panel pengelolaan</div>
        </div>
        <button type="button" class="dash-sidebar-close d-lg-none" aria-label="Tutup menu">
            <i class="fas fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="dash-sidebar-nav" aria-label="Menu pengelolaan">
        @foreach ($groups as $label => $items)
            <div class="dash-sidebar-label">{{ $label }}</div>
            @foreach ($items as [$name, $pattern, $icon, $text])
                <a href="{{ route($name) }}" @class(['dash-nav-item', 'active' => request()->routeIs($pattern)])
                   @if(request()->routeIs($name)) aria-current="page" @elseif(request()->routeIs($pattern)) aria-current="location" @endif>
                    <i class="fas {{ $icon }}" aria-hidden="true"></i>
                    <span>{{ $text }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="dash-sidebar-footer">
        <a href="{{ route('profile.edit') }}" @class(['dash-nav-item', 'active' => request()->routeIs('profile.*')])
           @if(request()->routeIs('profile.edit')) aria-current="page" @endif>
            <i class="fas fa-user" aria-hidden="true"></i>
            <span>Profil Saya</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dash-sidebar-logout">
                <i class="fas fa-right-from-bracket" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
