<x-stisla.dashboard.layout title="Penyulang">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Penyulang">
        <div class="mb-3 text-right">
            <a href="{{ route('penyulangs.create') }}" class="btn btn-primary">Tambah Penyulang</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Penyulang</th>
                        <th scope="col">Nama GI</th>
                        <th scope="col">Trafo GI</th>
                        <th scope="col">Jenis Penyulang</th>
                        <th scope="col">Kapasitas (A)</th>
                        <th scope="col">Kapasitas (MVA)</th>
                        <th scope="col">Beban Tertinggi (A)</th>
                        <th scope="col">Beban Tertinggi (MVA)</th>
                        <th scope="col">Beban Rata-rata (A)</th>
                        <th scope="col">Beban Rata-rata (MVA)</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penyulangs as $penyulang)
                        <tr>
                            <th scope="row">{{ $penyulang->nama_penyulang }}</th>
                            <td>{{ $penyulang->trafogi->gi->nama_gi }}</td>
                            <td>{{ $penyulang->trafogi->nama_trafo_gi }}</td>
                            <td>{{ $penyulang->jenis_penyulang }}</td>
                            <td>{{ $penyulang->kapasitas_ampere }}</td>
                            <td>{{ $penyulang->kapasitas_mva }}</td>
                            <td>{{ $penyulang->beban_tertinggi_ampere }}</td>
                            <td>{{ $penyulang->hasil_beban_tertinggi_ampere }}</td>
                            <td>{{ $penyulang->beban_rata_ampere }}</td>
                            <td>{{ $penyulang->hasil_beban_rata_ampere }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('penyulangs.edit', $penyulang) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Penyulang {{ $penyulang->nama_penyulang }}">Ubah</a>
                                <form method="POST" action="{{ route('penyulangs.destroy', $penyulang) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Penyulang ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Penyulang {{ $penyulang->nama_penyulang }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">Belum ada data Penyulang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $penyulangs->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
