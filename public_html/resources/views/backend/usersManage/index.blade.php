<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">{{ __('Pengguna') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mgmt-title mb-0"><i class="fas fa-users me-2"></i>Daftar Pengguna</h5>
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Tambah Pengguna
                        </a>
                    </div>
                    <x-admin-list-search :action="route('users.index')" :value="$search" label="Cari nama, email, atau nama pengguna" />
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr>
                                <th class="text-center" width="5%">#</th>
                                <th>Nama</th>
                                <th>Email atau nama pengguna</th>
                                <th class="text-center">Peran</th>
                                <th class="text-center">Mata Pelajaran</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr></thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="text-center align-middle">
                                            @if(method_exists($users, 'currentPage'))
                                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                            @else
                                                {{ $loop->iteration }}
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center gap-2">
                                                @php
                                                    $userPhotoUrl = $user->photo_path ? \App\Helpers\ImageOptimizer::getImageUrl($user->photo_path, false) : false;
                                                @endphp
                                                @if($userPhotoUrl)
                                                    <img src="{{ $userPhotoUrl }}" class="rounded-circle object-cover" style="width: 32px; height: 32px;" alt="{{ $user->name }}">
                                                @else
                                                    <div class="mgmt-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                                @endif
                                                <span style="font-weight:600;font-size:0.84rem;">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle" style="font-size:0.82rem;color:var(--dash-text-light);">{{ $user->email }}</td>
                                        <td class="text-center align-middle">
                                            @if($user->role === "teacher")
                                                <span class="badge badge-success"><i class="fas fa-chalkboard-teacher me-1"></i>Guru</span>
                                            @elseif ($user->role === 'admin')
                                                <span class="badge badge-primary">Administrator</span>
                                            @elseif ($user->role === 'staff')
                                                <span class="badge badge-info">Staf</span>
                                            @else
                                                <span class="badge bg-secondary">Pengguna</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($user->role === "teacher" && $user->subject)
                                                <span class="badge badge-info">{{ $user->subject->name }}</span>
                                            @else
                                                <span style="color:#cbd5e1;">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit" aria-hidden="true"></i> Ubah</a>
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" id="delete-form-{{ $user->id }}" onsubmit="return confirmDelete('delete-form-{{ $user->id }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash" aria-hidden="true"></i> Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-5"><div class="mgmt-empty"><i class="fas fa-users"></i><p>{{ $search === '' ? 'Belum ada pengguna' : 'Tidak ada pengguna yang cocok dengan pencarian.' }}</p></div></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <x-admin-pagination :items="$users" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>