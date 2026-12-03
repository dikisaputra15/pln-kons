<x-stisla.dashboard.layout title="Trafo GI">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Trafo GI">
        <div class="mb-3 text-right">
            <a href="{{ route('trafogis.create') }}" class="btn btn-primary">Tambah Trafo GI</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Trafo GI</th>
                        <th scope="col">GI</th>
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
                    @forelse ($trafogis as $trafogi)
                        <tr>
                            <th scope="row">{{ $trafogi->nama_trafo_gi }}</th>
                            <td>{{ $trafogi->gi->nama_gi }}</td>
                            <td>{{ $trafogi->kapasitas_ampere }}</td>
                            <td>{{ $trafogi->kapasitas_mva }}</td>
                            <td>{{ $trafogi->beban_tertinggi_ampere }}</td>
                            <td>{{ $trafogi->hasil_beban_tertinggi_ampere }}</td>
                            <td>{{ $trafogi->beban_rata_ampere }}</td>
                            <td>{{ $trafogi->hasil_beban_rata_ampere }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('trafogis.edit', $trafogi) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Trafo GI {{ $trafogi->nama_trafo_gi }}">Ubah</a>
                                <form method="POST" action="{{ route('trafogis.destroy', $trafogi) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Trafo GI ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Trafo GI {{ $trafogi->nama_trafo_gi }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data Trafo GI.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $trafogis->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
