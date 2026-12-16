<x-stisla.dashboard.layout title="List RAB">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar RAB">
        <div class="mb-3 text-right">
            <a href="{{ route('listrabs.create') }}" class="btn btn-primary">Tambah List RAB</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Jenis Permohonan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Unit Induk</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Kontrak</th>
                        <th scope="col">KHS</th>
                        <th scope="col">Program</th>
                        <th scope="col">GI</th>
                        <th scope="col">Trafo GI</th>
                        <th scope="col">Penyulang</th>
                        @foreach (\App\Models\Listrab::COST_COLUMNS as $label)
                            <th scope="col" class="text-right text-nowrap">{{ $label }}</th>
                        @endforeach
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listrabs as $listrab)
                        <tr>
                            <th scope="row">{{ $listrab->nama_pelanggan }}</th>
                            <td>{{ $listrab->jenis_permohonan }}</td>
                            <td>{{ $listrab->status }}</td>
                            <td>{{ $listrab->unit?->unitInduk?->nama_unit_induk ?? '—' }}</td>
                            <td>{{ $listrab->unit?->nama_unit ?? '—' }}</td>
                            <td>{{ $listrab->kontrak?->uraian_kontrak ?? '—' }}</td>
                            <td>{{ $listrab->khs?->nama_khs ?? '—' }}</td>
                            <td>{{ $listrab->program?->nama_program ?? '—' }}</td>
                            <td>{{ $listrab->penyulang?->trafogi?->gi?->nama_gi ?? '—' }}</td>
                            <td>{{ $listrab->penyulang?->trafogi?->nama_trafo_gi ?? '—' }}</td>
                            <td>{{ $listrab->penyulang?->nama_penyulang ?? '—' }}</td>
                            @foreach ($listrab::COST_COLUMNS as $field => $label)
                                <td class="text-right text-nowrap">Rp {{ number_format($listrab->{$field}, 2, ',', '.') }}</td>
                            @endforeach
                            <td class="text-right text-nowrap">
                                <a href="{{ route('listrabs.show', $listrab) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('listrabs.edit', $listrab) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('listrabs.destroy', $listrab) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus data List RAB ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="16" class="text-center text-muted">Belum ada data List RAB.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $listrabs->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
