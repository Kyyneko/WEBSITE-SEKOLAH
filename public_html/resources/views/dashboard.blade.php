<x-app-layout>
    <x-slot name="header">
        <h2>Ringkasan</h2>
    </x-slot>

    @php
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $tasks = [
            ['route' => 'articles.create', 'icon' => 'fa-pen', 'title' => 'Tulis artikel', 'description' => 'Bagikan berita atau kegiatan sekolah.'],
            ['route' => 'perangkat', 'icon' => 'fa-folder-open', 'title' => 'Dokumen pembelajaran', 'description' => $isAdmin ? 'Tinjau dan kelola dokumen yang diunggah.' : 'Unggah dokumen dan lihat status persetujuannya.'],
        ];
        if ($isAdmin) {
            $tasks[] = ['route' => 'ads.create', 'icon' => 'fa-bullhorn', 'title' => 'Buat pengumuman', 'description' => 'Tampilkan informasi penting di beranda sekolah.'];
            $tasks[] = ['route' => 'gallery.index', 'icon' => 'fa-images', 'title' => 'Kelola galeri', 'description' => 'Tambahkan foto kegiatan sekolah.'];
            $tasks[] = ['route' => 'users.index', 'icon' => 'fa-users', 'title' => 'Kelola akun', 'description' => 'Tambahkan atau perbarui akun guru dan staf.'];
            $tasks[] = ['route' => 'settings.edit', 'icon' => 'fa-sliders', 'title' => 'Pengaturan sekolah', 'description' => 'Perbarui identitas, kontak, dan foto beranda.'];
        } else {
            $tasks[] = ['route' => 'articles.index', 'icon' => 'fa-newspaper', 'title' => 'Daftar artikel', 'description' => 'Lihat dan kelola artikel yang sudah dibuat.'];
            $tasks[] = ['route' => 'profile.edit', 'icon' => 'fa-user', 'title' => 'Profil saya', 'description' => 'Perbarui informasi akun Anda.'];
        }
    @endphp

    <div class="container-xl dashboard-home">
        <section class="dashboard-welcome" aria-labelledby="welcome-title">
            <div>
                <h1 id="welcome-title">Selamat datang, {{ $user->name }}</h1>
                <p>{{ $isAdmin ? 'Kelola informasi dan kegiatan sekolah dari panel ini.' : 'Kelola artikel, dokumen pembelajaran, dan profil Anda.' }}</p>
            </div>
        </section>

        @if ($isAdmin)
            @php
                $pendingDocuments = \App\Models\Document::where('status', 'pending')
                    ->whereHas('user', fn ($query) => $query->where('role', 'teacher'))
                    ->count();
            @endphp
            @if ($pendingDocuments > 0)
                <a href="{{ route('perangkat') }}" class="dashboard-pending">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <span><strong>{{ $pendingDocuments }} dokumen</strong> menunggu pemeriksaan</span>
                    <span class="ms-auto">Tinjau <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></span>
                </a>
            @endif
        @endif

        <section aria-labelledby="tasks-title">
            <h2 id="tasks-title" class="dashboard-heading">Apa yang ingin Anda lakukan?</h2>
            <div class="dashboard-tasks">
                @foreach ($tasks as $task)
                    <a class="dashboard-task" href="{{ route($task['route']) }}">
                        <span class="dashboard-task-icon"><i class="fas {{ $task['icon'] }}" aria-hidden="true"></i></span>
                        <span>
                            <strong>{{ $task['title'] }}</strong>
                            <span class="dashboard-task-description">{{ $task['description'] }}</span>
                        </span>
                        <i class="fas fa-chevron-right dashboard-task-arrow" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </section>

        @if ($isAdmin)
            <section class="dashboard-summary" aria-labelledby="summary-title">
                <h2 id="summary-title" class="dashboard-heading">Ringkasan data</h2>
                <dl class="dashboard-totals">
                    <div><dt>Akun pengguna</dt><dd>{{ \App\Models\User::count() }}</dd></div>
                    <div><dt>Artikel</dt><dd>{{ \App\Models\Article::count() }}</dd></div>
                    <div><dt>Organisasi & ekskul</dt><dd>{{ \App\Models\Organisasi::count() }}</dd></div>
                    <div><dt>Mata pelajaran</dt><dd>{{ \App\Models\Subject::count() }}</dd></div>
                </dl>
            </section>
        @endif
    </div>

    @push('styles')
    <style>
        .dashboard-home { padding-block: clamp(1rem, 3vw, 2rem); }
        .dashboard-welcome {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: clamp(1.25rem, 4vw, 2.5rem);
            border-radius: 1rem;
            color: #fff;
            background: linear-gradient(120deg, #193653, #1e5193);
            margin-bottom: 1.75rem;
        }
        .dashboard-welcome h1 {
            font-size: clamp(1.65rem, 4vw, 2.4rem);
            font-weight: 750;
            overflow-wrap: anywhere;
            margin: 0 0 .4rem;
        }
        .dashboard-welcome p { color: #e1ebf8; margin: 0; }
        .dashboard-heading { font-size: 1.25rem; font-weight: 750; margin: 0 0 .85rem; }
        .dashboard-pending {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .75rem;
            padding: .9rem 1rem;
            border-radius: .75rem;
            border: 1px solid #e8c981;
            background: #fff8e7;
            color: #694510;
            text-decoration: none;
            margin-bottom: 1.5rem;
        }
        .dashboard-pending:hover { color: #53350c; text-decoration: underline; }
        .dashboard-tasks, .dashboard-totals {
            display: grid;
            gap: .75rem;
        }
        .dashboard-tasks { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 575.98px) { .dashboard-tasks { grid-template-columns: 1fr; } }
        @media (min-width: 1200px) { .dashboard-tasks { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .dashboard-task {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: .8rem;
            min-height: 5.75rem;
            padding: 1rem;
            border: 1px solid var(--dash-border);
            border-radius: .8rem;
            background: #fff;
            color: var(--dash-text);
            text-decoration: none;
        }
        .dashboard-task:hover { border-color: #91b3df; color: #154b92; background: #fcfdff; }
        .dashboard-task-icon {
            display: grid;
            place-items: center;
            width: 2.5rem;
            height: 2.5rem;
            color: #1d5194;
            background: #e9f1fb;
            border-radius: .65rem;
        }
        .dashboard-task-description { display: block; font-size: .875rem; color: #52647a; margin-top: .15rem; }
        .dashboard-task-arrow { font-size: .75rem; color: #52647a; }
        .dashboard-summary { margin-top: 1.75rem; }
        .dashboard-totals { grid-template-columns: repeat(auto-fit, minmax(min(100%, 9rem), 1fr)); margin: 0; }
        .dashboard-totals > div {
            padding: .85rem 1rem;
            border: 1px solid var(--dash-border);
            border-radius: .75rem;
            background: #fff;
        }
        .dashboard-totals dt { font-size: .875rem; color: #52647a; font-weight: 600; }
        .dashboard-totals dd { font-size: 1.5rem; font-weight: 750; margin: 0; }
    </style>
    @endpush
</x-app-layout>
