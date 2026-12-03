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

                    @if ($units->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('units.create') }}">Unit</a> terlebih dahulu agar bisa membuat Program.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_unit">Unit</label>
                        <select id="id_unit" name="id_unit"
                            @class(['form-control', 'is-invalid' => $errors->has('id_unit')])
                            @error('id_unit') aria-invalid="true" aria-describedby="id_unit-error" @enderror
                            required>
                            <option value="">Pilih Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" @selected(old('id_unit', $program?->id_unit) == $unit->id)>
                                    {{ $unit->kode_unit }} — {{ $unit->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_unit')
                            <div id="id_unit-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_program" label="Nama Program" type="text"
                        :value="old('nama_program', $program?->nama_program)" maxlength="255" required />

                    <x-stisla.form-input name="pagu" label="Pagu" type="number"
                        :value="old('pagu', $program?->pagu)" min="0" step="any" required />

                    <a href="{{ route('programs.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($units->isEmpty())>
                        {{ $program ? 'Simpan Perubahan' : 'Simpan Program' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
