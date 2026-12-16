<x-stisla.dashboard.layout title="Kontrak">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Kontrak">
        <div class="mb-3 text-right">
            <a href="{{ route('kontraks.create') }}" class="btn btn-primary">Tambah Kontrak</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nomor Kontrak</th>
                        <th scope="col">Uraian Kontrak</th>
                        <th scope="col">Jenis Kontrak</th>
                        <th scope="col">KHS</th>
                        <th scope="col">Nama Pelaksana</th>
                        <th scope="col">Program</th>
                        <th scope="col">PRK</th>
                        <th scope="col">Nilai Kontrak</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kontraks as $kontrak)
                        <tr>
                            <td>{{ $kontrak->no_kontrak ?? '—' }}</td>
                            <th scope="row">{{ $kontrak->uraian_kontrak }}</th>
                            <td>{{ $kontrak->jenis_kontrak }}</td>
                            <td>{{ $kontrak->khs?->keteranganKontrak() ?? '—' }}</td>
                            <td>{{ $kontrak->nama_pelaksana ?? $kontrak->khs?->pelaksana?->nama_pelaksana ?? '—' }}</td>
                            <td>{{ $kontrak->program?->nama_program ?? '—' }}</td>
                            <td>{{ $kontrak->prk?->nama_prk ?? '—' }}</td>
                            <td>{{ $kontrak->total_kontrak ?? 0 }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('kontraks.edit', $kontrak) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Kontrak {{ $kontrak->uraian_kontrak }}">Ubah</a>
                                <form method="POST" action="{{ route('kontraks.destroy', $kontrak) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Kontrak ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Kontrak {{ $kontrak->uraian_kontrak }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data Kontrak.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kontraks->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
