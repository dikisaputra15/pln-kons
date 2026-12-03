<x-stisla.dashboard.layout title="PRK">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar PRK">
        <div class="mb-3 text-right">
            <a href="{{ route('prks.create') }}" class="btn btn-primary">Tambah PRK</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama PRK</th>
                        <th scope="col">Program</th>
                        <th scope="col">Pagu</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prks as $prk)
                        <tr>
                            <th scope="row">{{ $prk->nama_prk }}</th>
                            <td>{{ $prk->program->nama_program }}</td>
                            <td>{{ $prk->pagu }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('prks.edit', $prk) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah PRK {{ $prk->nama_prk }}">Ubah</a>
                                <form method="POST" action="{{ route('prks.destroy', $prk) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus PRK ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus PRK {{ $prk->nama_prk }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data PRK.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $prks->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
