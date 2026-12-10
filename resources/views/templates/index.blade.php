<x-stisla.dashboard.layout title="Template">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Template">
        <div class="mb-3 text-right">
            <a href="{{ route('templates.create') }}" class="btn btn-primary">Tambah Template</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Uraian Template</th>
                        <th scope="col">Satuan Template</th>
                        <th scope="col">Uraian Item</th>
                        <th scope="col">Jenis Item</th>
                        <th scope="col">Satuan Item</th>
                        <th scope="col">Kategori Item</th>
                        <th scope="col">Jenis Pekerjaan Item</th>
                        <th scope="col">Subjenis Pekerjaan Item</th>
                        <th scope="col">Jenis Pengadaan Item</th>
                        <th scope="col">Unit Induk</th>
                        <th scope="col">Unit</th>
                        <th scope="col" class="text-right">Koefisien</th>
                        <th scope="col" class="text-right">Harga Satuan Item</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>{{ $template->listTemplate?->uraian_template ?? '—' }}</td>
                            <td>{{ $template->listTemplate?->satuan?->nama_satuan ?? '—' }}</td>
                            <td>{{ $template->item?->uraian_item ?? '—' }}</td>
                            <td>{{ $template->item?->jenis?->nama_jenis ?? '—' }}</td>
                            <td>{{ $template->item?->satuan?->nama_satuan ?? '—' }}</td>
                            <td>{{ $template->item?->jenisPekerjaan?->kategori?->kategori ?? '—' }}</td>
                            <td>{{ $template->item?->jenisPekerjaan?->jenis_pekerjaan ?? '—' }}</td>
                            <td>{{ $template->item?->subJenisPekerjaan?->subjenis_pekerjaan ?? '—' }}</td>
                            <td>{{ $template->item?->jenisPengadaan?->jenis_pengadaan ?? '—' }}</td>
                            <td>{{ $template->item?->unit?->unitInduk?->nama_unit_induk ?? '—' }}</td>
                            <td>{{ $template->item?->unit?->nama_unit ?? '—' }}</td>
                            <td class="text-right text-nowrap">{{ number_format((float) $template->koefisien, 2, ',', '.') }}</td>
                            <td class="text-right text-nowrap">{{ number_format((float) $template->harga_satuan_item, 2, ',', '.') }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('templates.edit', $template) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Template {{ $template->id }}">Ubah</a>
                                <form method="POST" action="{{ route('templates.destroy', $template) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Template ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Template {{ $template->id }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center text-muted">Belum ada data Template.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $templates->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
