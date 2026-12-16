<x-stisla.dashboard.layout title="Daya Pelanggan">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Daya Pelanggan">
        <div class="mb-3 text-right">
            <a href="{{ route('dayapelanggans.create') }}" class="btn btn-primary">Tambah Daya Pelanggan</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID Pelanggan</th>
                        <th scope="col">Uraian</th>
                        <th scope="col">Jumlah PLG</th>
                        <th scope="col">Tarif Awal</th>
                        <th scope="col">Daya Awal (VA)</th>
                        <th scope="col">Tarif Akhir</th>
                        <th scope="col">Daya Akhir (VA)</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dayapelanggans as $dayapelanggan)
                        <tr>
                            <th scope="row">{{ $dayapelanggan->listRab?->id_pelanggan ?? $dayapelanggan->id_pelanggan }}</th>
                            <td>{{ $dayapelanggan->listRab?->nama_pelanggan ?? '—' }}</td>
                            <td>{{ $dayapelanggan->jumlah_plg }}</td>
                            <td>{{ $dayapelanggan->tarif_awal }}</td>
                            <td>{{ $dayapelanggan->daya_awal }}</td>
                            <td>{{ $dayapelanggan->tarif_akhir }}</td>
                            <td>{{ $dayapelanggan->daya_akhir }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('dayapelanggans.edit', $dayapelanggan) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah daya pelanggan {{ $dayapelanggan->id_pelanggan }}">Ubah</a>
                                <form method="POST" action="{{ route('dayapelanggans.destroy', $dayapelanggan) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus daya pelanggan ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus daya pelanggan {{ $dayapelanggan->id_pelanggan }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data daya pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $dayapelanggans->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
