<x-stisla.dashboard.layout title="KHS">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar KHS">
        <div class="mb-3 text-right">
            <a href="{{ route('khs.create') }}" class="btn btn-primary">Tambah KHS</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama KHS</th>
                        <th scope="col">Nomor Kontrak</th>
                        <th scope="col">Pelaksana</th>
                        <th scope="col">Pagu KHS</th>
                        <th scope="col">Total Nilai Kontrak</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarKhs as $khs)
                        <tr>
                            <th scope="row">{{ $khs->nama_khs }}</th>
                            <td>{{ $khs->no_kontrak ?? '—' }}</td>
                            <td>{{ $khs->pelaksana->nama_pelaksana }}</td>
                            <td>Rp {{ number_format($khs->pagu_khs, 2, ',', '.') }}</td>
                            <td>Rp {{ number_format($khs->totalNilaiKontrak(), 2, ',', '.') }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('khs.edit', $khs) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah KHS {{ $khs->nama_khs }}">Ubah</a>
                                <form method="POST" action="{{ route('khs.destroy', $khs) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus KHS ini beserta semua kontrak yang terkait?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus KHS {{ $khs->nama_khs }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data KHS.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $daftarKhs->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
