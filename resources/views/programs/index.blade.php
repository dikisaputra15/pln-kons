<x-stisla.dashboard.layout title="Program">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <x-stisla.card title="Daftar Program">
        <div class="mb-3 text-right">
            <a href="{{ route('programs.create') }}" class="btn btn-primary">Tambah Program</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nama Program</th>
                        <th scope="col">UID</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Pagu</th>
                        <th scope="col">Terkontrak</th>
                        <th scope="col">% Terkontrak</th>
                        <th scope="col">Realisasi</th>
                        <th scope="col">% Realisasi</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $program)
                        <tr>
                            <th scope="row">{{ $program->nama_program }}</th>
                            <td>{{ $program->unitInduk?->nama_unit_induk ?? '—' }}</td>
                            <td>{{ $program->unit ? $program->unit->kode_unit.' — '.$program->unit->nama_unit : '—' }}</td>
                            @php($totals = $program->ringkasanAnggaran())
                            <td class="text-nowrap">Rp {{ number_format($totals['pagu'], 2, ',', '.') }}</td>
                            @foreach (['terkontrak', 'realisasi'] as $field)
                                <td class="text-nowrap">Rp {{ number_format($totals[$field], 2, ',', '.') }}</td>
                                <td>{{ $totals['pagu'] > 0 ? number_format($totals[$field] / $totals['pagu'] * 100, 2, ',', '.').'%' : '—' }}</td>
                            @endforeach
                            <td class="text-right text-nowrap">
                                <a href="{{ route('programs.edit', $program) }}" class="btn btn-outline-primary btn-sm"
                                    aria-label="Ubah Program {{ $program->nama_program }}">Ubah</a>
                                <form method="POST" action="{{ route('programs.destroy', $program) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus Program ini?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Hapus Program {{ $program->nama_program }}">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data program.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $programs->links('pagination::bootstrap-4') }}
    </x-stisla.card>
</x-stisla.dashboard.layout>
