<x-stisla.dashboard.layout title="Gardu Distribusi">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Gardu Distribusi">
        <div class="mb-3 text-right">
            <a href="{{ route('gardudistribusis.create') }}" class="btn btn-primary">Tambah Gardu Distribusi</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama GI</th>
                        <th scope="col">Nama Trafo GI</th>
                        <th scope="col">Penyulang</th>
                        <th scope="col">Nama Gardu</th>
                        <th scope="col">Jenis Gardu</th>
                        <th scope="col">Kapasitas (kVA)</th>
                        <th scope="col">Kapasitas (A)</th>
                        <th scope="col">Beban Terakhir (kVA)</th>
                        <th scope="col">Beban Terakhir (A)</th>
                        <th scope="col">Kapasitas PHBTR</th>
                        <th scope="col">PHBTR Terpakai</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gardudistribusis as $gardudistribusi)
                        <tr>
                            <td scope="row">{{ $gardudistribusi->penyulang?->trafogi?->gi?->nama_gi ?? '—' }}</td>
                            <td>{{ $gardudistribusi->penyulang?->trafogi?->nama_trafo_gi ?? '—' }}</td>
                            <td>{{ $gardudistribusi->penyulang?->nama_penyulang ?? '—' }}</td>
                            <th>{{ $gardudistribusi->nama_gardu }}</th>
                            <td>{{ $gardudistribusi->jenis }}</td>
                            <td>{{ $gardudistribusi->kapasitas_kva }}</td>
                            <td>{{ $gardudistribusi->kapasitas_ampere }}</td>
                            <td>{{ $gardudistribusi->beban_terakhir }}</td>
                            <td>{{ $gardudistribusi->hasil_beban_terakhir }}</td>
                            <td>{{ $gardudistribusi->kapasitas_phbtr }}</td>
                            <td>{{ $gardudistribusi->phbtr_terpakai }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('gardudistribusis.edit', $gardudistribusi) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Gardu Distribusi {{ $gardudistribusi->nama_gardu }}">Ubah</a>
                                <form method="POST" action="{{ route('gardudistribusis.destroy', $gardudistribusi) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Gardu Distribusi ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Gardu Distribusi {{ $gardudistribusi->nama_gardu }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted">Belum ada data Gardu Distribusi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $gardudistribusis->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
