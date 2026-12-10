<x-stisla.dashboard.layout title="Item">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Item">
        <div class="mb-3 text-right">
            <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Item</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Uraian Item</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Jenis Pekerjaan</th>
                        <th scope="col">Subjenis Pekerjaan</th>
                        <th scope="col">Jenis Pengadaan</th>
                        <th scope="col">Unit Induk</th>
                        <th scope="col">Unit</th>
                        <th scope="col">KHS</th>
                        <th scope="col" class="text-right">Harga Satuan Analisa</th>
                        <th scope="col" class="text-right">Harga Satuan Kontrak</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->uraian_item ?? '—' }}</td>
                            <td>{{ $item->jenis?->nama_jenis ?? '—' }}</td>
                            <td>{{ $item->satuan?->nama_satuan ?? '—' }}</td>
                            <td>{{ $item->jenisPekerjaan?->kategori?->kategori ?? '—' }}</td>
                            <td>{{ $item->jenisPekerjaan?->jenis_pekerjaan ?? '—' }}</td>
                            <td>{{ $item->subJenisPekerjaan?->subjenis_pekerjaan ?? '—' }}</td>
                            <td>{{ $item->jenisPengadaan?->jenis_pengadaan ?? '—' }}</td>
                            <td>{{ $item->unit?->unitInduk?->nama_unit_induk ?? '—' }}</td>
                            <td>{{ $item->unit?->nama_unit ?? '—' }}</td>
                            <td>{{ $item->khs?->nama_khs ?? '—' }}</td>
                            <td class="text-right text-nowrap">{{ number_format((float) $item->harga_satuan_analisa, 2, ',', '.') }}</td>
                            <td class="text-right text-nowrap">{{ number_format((float) $item->harga_satuan_kontrak, 2, ',', '.') }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Item {{ $item->id }}">Ubah</a>
                                <form method="POST" action="{{ route('items.destroy', $item) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Item ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Item {{ $item->id }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted">Belum ada data Item.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
