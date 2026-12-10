<x-stisla.dashboard.layout title="Stok Material">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Stok Material">
        <div class="mb-3 text-right">
            <a href="{{ route('stokmaterials.create') }}" class="btn btn-primary">Tambah Stok Material</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Material</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Stok SAP</th>
                        <th scope="col">Stok Fisik</th>
                        <th scope="col">Kebutuhan Jangka Panjang</th>
                        <th scope="col">Kebutuhan Jangka Pendek</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stokmaterials as $stokmaterial)
                        <tr>
                            <th scope="row">{{ $stokmaterial->nama_material }}</th>
                            <td>{{ $stokmaterial->satuan->nama_satuan }}</td>
                            <td>{{ $stokmaterial->stok_sap ?? '—' }}</td>
                            <td>{{ $stokmaterial->stok_fisik ?? '—' }}</td>
                            <td>{{ $stokmaterial->kebutuhan_jangka_panjang ?? '—' }}</td>
                            <td>{{ $stokmaterial->kebutuhan_jangka_pendek ?? '—' }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('stokmaterials.edit', $stokmaterial) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Stok Material {{ $stokmaterial->nama_material }}">Ubah</a>
                                <form method="POST" action="{{ route('stokmaterials.destroy', $stokmaterial) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Stok Material ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Stok Material {{ $stokmaterial->nama_material }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data Stok Material.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $stokmaterials->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
