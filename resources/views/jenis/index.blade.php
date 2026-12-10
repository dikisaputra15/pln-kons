<x-stisla.dashboard.layout title="Jenis">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Jenis">
        <div class="mb-3 text-right">
            <a href="{{ route('jenis.create') }}" class="btn btn-primary">Tambah Jenis</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Jenis</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarJenis as $jenis)
                        <tr>
                            <th scope="row">{{ $jenis->nama_jenis }}</th>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('jenis.edit', $jenis) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Jenis {{ $jenis->nama_jenis }}">Ubah</a>
                                <form method="POST" action="{{ route('jenis.destroy', $jenis) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Jenis ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Jenis {{ $jenis->nama_jenis }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada data Jenis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $daftarJenis->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
