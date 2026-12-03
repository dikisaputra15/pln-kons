<x-stisla.dashboard.layout title="Pelaksana">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Pelaksana">
        <div class="mb-3 text-right">
            <a href="{{ route('pelaksanas.create') }}" class="btn btn-primary">Tambah Pelaksana</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Pelaksana</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelaksanas as $pelaksana)
                        <tr>
                            <th scope="row">{{ $pelaksana->nama_pelaksana }}</th>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('pelaksanas.edit', $pelaksana) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah pelaksana {{ $pelaksana->nama_pelaksana }}">Ubah</a>
                                <form method="POST" action="{{ route('pelaksanas.destroy', $pelaksana) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus pelaksana ini beserta seluruh KHS dan kontrak yang terkait?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus pelaksana {{ $pelaksana->nama_pelaksana }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada data pelaksana.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pelaksanas->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
