<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">{{ __('Mata Pelajaran') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mgmt-title mb-0"><i class="fas fa-book me-2"></i>Daftar Mata Pelajaran</h5>
                        <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1" aria-hidden="true"></i> Tambah Mata Pelajaran
                        </a>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="mgmt-stat">
                            <div class="mgmt-stat-icon" style="background:rgba(245,158,11,0.08);color:#d97706;"><i class="fas fa-book"></i></div>
                            <div>
                                <div class="mgmt-stat-val">{{ $subjects->count() }}</div>
                                <div class="mgmt-stat-lbl">Di halaman ini</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr>
                                <th class="text-center" width="5%">No.</th>
                                <th width="30%">Nama Mata Pelajaran</th>
                                <th>Deskripsi</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr></thead>
                            <tbody>
                                @forelse ($subjects as $subject)
                                    <tr>
                                        <td class="text-center align-middle">
                                            {{ $subjects->firstItem() + $loop->index }}
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="mgmt-icon" style="background:rgba(245,158,11,0.08);color:#d97706;"><i class="fas fa-book"></i></div>
                                                <span style="font-weight:600;font-size:0.84rem;">{{ $subject->name }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle" style="font-size:0.82rem;color:var(--dash-text-light);">
                                            {!! Str::limit(strip_tags($subject->description), 100) !!}
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                                <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit" aria-hidden="true"></i> Ubah</a>
                                                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline" id="delete-form-{{ $subject->id }}" onsubmit="return confirmDelete('delete-form-{{ $subject->id }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash" aria-hidden="true"></i> Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-5"><div class="mgmt-empty"><i class="fas fa-book"></i><p>Belum ada mata pelajaran</p></div></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <x-admin-pagination :items="$subjects" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
