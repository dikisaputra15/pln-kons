<x-stisla.dashboard.layout title="RAB">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar RAB">
        <div class="mb-3 text-right">
            <a href="{{ route('rabs.create') }}" class="btn btn-primary">Tambah RAB</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Pelanggan</th>
                        <th scope="col">ID WO</th>
                        <th scope="col">Uraian Item</th>
                        <th scope="col">Program</th>
                        <th scope="col">PRK</th>
                        <th scope="col">Kontrak</th>
                        <th scope="col" class="text-right" title="Harga Satuan Analisa">HSA</th>
                        <th scope="col" class="text-right" title="Harga Satuan Kontrak">HS</th>
                        <th scope="col">Jumlah Harga</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rabs as $rab)
                        <tr>
                            <th scope="row">{{ $rab->listRab?->nama_pelanggan ?? '—' }}</th>
                            <td>{{ $rab->listRab?->id_wo ?? '—' }}</td>
                            <td>{{ $rab->item?->uraian_item ?? '—' }}</td>
                            <td>{{ $rab->prk?->program?->nama_program ?? '—' }}</td>
                            <td>{{ $rab->prk?->nama_prk ?? '—' }}</td>
                            <td>{{ $rab->kontrak?->uraian_kontrak ?? '—' }}</td>
                            @foreach ([$rab->item?->harga_satuan_analisa, $rab->item?->harga_satuan_kontrak] as $harga)
                                <td class="text-right text-nowrap">{{ $harga === null ? '—' : 'Rp '.number_format((float) $harga, 2, ',', '.') }}</td>
                            @endforeach
                            <td>{{ $rab->jumlah_harga }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('rabs.show', $rab) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('rabs.edit', $rab) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('rabs.destroy', $rab) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus RAB ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">Belum ada data RAB.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $rabs->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
