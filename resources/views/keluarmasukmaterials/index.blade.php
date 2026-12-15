<x-stisla.dashboard.layout title="Keluar Masuk Material">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Keluar Masuk Material">
        <div class="mb-3 text-right">
            <a href="{{ route('keluarmasukmaterials.create') }}" class="btn btn-primary">Tambah Keluar Masuk Material</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Material</th>
                        <th scope="col">Kontrak Material</th>
                        <th scope="col">No. WO</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Volume</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Keluar/Masuk</th>
                        <th scope="col">Tanggal Keluar/Masuk</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($keluarmasukmaterials as $keluarmasukmaterial)
                        <tr>
                            <th scope="row">{{ $keluarmasukmaterial->kontrakMaterial->stokMaterial->nama_material }}</th>
                            <td>#{{ $keluarmasukmaterial->id_kontrak_material }}</td>
                            <td>{{ $keluarmasukmaterial->listRab->no_wo }}</td>
                            <td>{{ $keluarmasukmaterial->kontrakMaterial->stokMaterial->satuan->nama_satuan }}</td>
                            <td>{{ $keluarmasukmaterial->volume }}</td>
                            <td>{{ $keluarmasukmaterial->jenis }}</td>
                            <td>{{ $keluarmasukmaterial::ARAH_PER_JENIS[$keluarmasukmaterial->jenis] ?? $keluarmasukmaterial->keluar_masuk }}</td>
                            <td>{{ $keluarmasukmaterial->tgl_keluar_masuk }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('keluarmasukmaterials.edit', $keluarmasukmaterial) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Keluar Masuk Material {{ $keluarmasukmaterial->kontrakMaterial->stokMaterial->nama_material }}">Ubah</a>
                                <form method="POST" action="{{ route('keluarmasukmaterials.destroy', $keluarmasukmaterial) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Keluar Masuk Material ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Keluar Masuk Material {{ $keluarmasukmaterial->kontrakMaterial->stokMaterial->nama_material }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data Keluar Masuk Material.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $keluarmasukmaterials->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
