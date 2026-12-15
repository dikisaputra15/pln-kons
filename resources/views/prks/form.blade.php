@php($title = $prk ? 'Ubah PRK' : 'Tambah PRK')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data PRK">
                <form method="POST" action="{{ $prk ? route('prks.update', $prk) : route('prks.store') }}">
                    @csrf

                    @if ($prk)
                        @method('PUT')
                    @endif

                    @if ($programs->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('programs.create') }}">Program</a> terlebih dahulu agar bisa membuat PRK.
                        </div>
                    @endif

                    <x-stisla.uid-unit-select :uids="$uids" :units="$units" :record="$prk" />

                    <div class="form-group">
                        <label for="id_program">Program</label>
                        <select id="id_program" name="id_program"
                            @class(['form-control', 'is-invalid' => $errors->has('id_program')])
                            @error('id_program') aria-invalid="true" aria-describedby="id_program-error" @enderror
                            required>
                            <option value="">Pilih Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}" @selected(old('id_program', $prk?->id_program) == $program->id)>
                                    {{ $program->nama_program }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_program')
                            <div id="id_program-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_prk" label="Nama PRK" type="text"
                        :value="old('nama_prk', $prk?->nama_prk)" maxlength="255" required />

                    <dl class="row">
                        @foreach (['Pagu' => 'pagu_prk', 'Terkontrak' => 'terkontrak', 'Realisasi' => 'realisasi'] as $label => $field)
                            <dt class="col-5">{{ $label }}</dt>
                            <dd class="col-7">Rp {{ number_format($prk?->{$field} ?? 0, 2, ',', '.') }}</dd>
                            @if ($field !== 'pagu_prk')
                                @php($percent = $prk?->persentase($prk?->{$field} ?? 0))
                                <dt class="col-5">% {{ $label }}</dt>
                                <dd class="col-7">{{ $percent === null ? '—' : number_format($percent, 2, ',', '.').'%' }}</dd>
                            @endif
                        @endforeach
                    </dl>

                    <a href="{{ route('prks.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($programs->isEmpty())>
                        {{ $prk ? 'Simpan Perubahan' : 'Simpan PRK' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
