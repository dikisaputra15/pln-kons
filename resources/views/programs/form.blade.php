@php($title = $program ? 'Ubah Program' : 'Tambah Program')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Program">
                <form method="POST" action="{{ $program ? route('programs.update', $program) : route('programs.store') }}">
                    @csrf

                    @if ($program)
                        @method('PUT')
                    @endif

                    @if ($uids->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('uids.create') }}">UID</a> terlebih dahulu agar bisa membuat Program.
                        </div>
                    @endif

                    <x-stisla.uid-unit-select :uids="$uids" :units="$units" :record="$program" />

                    <x-stisla.form-input name="nama_program" label="Nama Program" type="text"
                        :value="old('nama_program', $program?->nama_program)" maxlength="255" required />

                    @php($totals = $program?->ringkasanAnggaran() ?? ['pagu' => 0, 'terkontrak' => 0, 'realisasi' => 0])
                    <dl class="row">
                        @foreach (['Pagu' => 'pagu', 'Terkontrak' => 'terkontrak', 'Realisasi' => 'realisasi'] as $label => $field)
                            <dt class="col-5">{{ $label }}</dt>
                            <dd class="col-7">Rp {{ number_format($totals[$field], 2, ',', '.') }}</dd>
                            @if ($field !== 'pagu')
                                <dt class="col-5">% {{ $label }}</dt>
                                <dd class="col-7">{{ $totals['pagu'] > 0 ? number_format($totals[$field] / $totals['pagu'] * 100, 2, ',', '.').'%' : '—' }}</dd>
                            @endif
                        @endforeach
                    </dl>

                    <a href="{{ route('programs.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($uids->isEmpty())>
                        {{ $program ? 'Simpan Perubahan' : 'Simpan Program' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
