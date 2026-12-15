<x-stisla.dashboard.layout title="Kontrak Material">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Kontrak Material">
        <div class="mb-3 text-right">
            <a href="{{ route('kontrakmaterials.create') }}" class="btn btn-primary">Tambah Kontrak Material</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Material</th>
                        <th scope="col">Penyedia</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Volume</th>
                        <th scope="col">Tanggal Aktif</th>
                        <th scope="col">Tanggal Berakhir</th>
                        <th scope="col">Tanggal Pengiriman</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kontrakmaterials as $kontrakmaterial)
                        <tr>
                            <th scope="row">{{ $kontrakmaterial->stokMaterial->nama_material }}</th>
                            <td>{{ $kontrakmaterial->pelaksana->nama_pelaksana }}</td>
                            <td>{{ $kontrakmaterial->stokMaterial->satuan->nama_satuan }}</td>
                            <td>{{ $kontrakmaterial->volume }}</td>
                            <td>{{ $kontrakmaterial->tgl_aktif }}</td>
                            <td>{{ $kontrakmaterial->tgl_berakhir }}</td>
                            <td>{{ $kontrakmaterial->transaksiTerakhir?->tgl_keluar_masuk ?? '—' }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('kontrakmaterials.edit', $kontrakmaterial) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Kontrak Material {{ $kontrakmaterial->stokMaterial->nama_material }}">Ubah</a>
                                <form method="POST" action="{{ route('kontrakmaterials.destroy', $kontrakmaterial) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Kontrak Material ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Kontrak Material {{ $kontrakmaterial->stokMaterial->nama_material }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data Kontrak Material.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kontrakmaterials->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
