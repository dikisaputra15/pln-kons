<x-stisla.dashboard.layout title="List Template">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar List Template">
        <div class="mb-3 text-right">
            <a href="{{ route('listtemplates.create') }}" class="btn btn-primary">Tambah List Template</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Uraian Template</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listtemplates as $listtemplate)
                        <tr>
                            <td>{{ $listtemplate->kategori->kategori }}</td>
                            <td>{{ $listtemplate->satuan->nama_satuan }}</td>
                            <th scope="row">{{ $listtemplate->uraian_template }}</th>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('listtemplates.edit', $listtemplate) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah List Template {{ $listtemplate->uraian_template }}">Ubah</a>
                                <form method="POST" action="{{ route('listtemplates.destroy', $listtemplate) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus List Template ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus List Template {{ $listtemplate->uraian_template }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data List Template.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $listtemplates->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
