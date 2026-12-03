@php($title = $trafogi ? 'Ubah Trafo GI' : 'Tambah Trafo GI')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Trafo GI">
                <form method="POST" action="{{ $trafogi ? route('trafogis.update', $trafogi) : route('trafogis.store') }}">
                    @csrf

                    @if ($trafogi)
                        @method('PUT')
                    @endif

                    @if ($gis->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('gis.create') }}">GI</a> terlebih dahulu agar bisa menambahkan Trafo GI.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_gi">GI</label>
                        <select id="id_gi" name="id_gi"
                            @class(['form-control', 'is-invalid' => $errors->has('id_gi')])
                            @error('id_gi') aria-invalid="true" aria-describedby="id_gi-error" @enderror
                            required>
                            <option value="">Pilih GI</option>
                            @foreach ($gis as $gi)
                                <option value="{{ $gi->id }}" @selected(old('id_gi', $trafogi?->id_gi) == $gi->id)>
                                    {{ $gi->nama_gi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_gi')
                            <div id="id_gi-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_trafo_gi" label="Nama Trafo GI" type="text"
                        :value="old('nama_trafo_gi', $trafogi?->nama_trafo_gi)" maxlength="255" required />

                    <x-stisla.form-input name="kapasitas_ampere" label="Kapasitas (A)" type="number"
                        :value="old('kapasitas_ampere', $trafogi?->kapasitas_ampere)" min="0" step="any" required />

                    <x-stisla.form-input name="beban_tertinggi_ampere" label="Beban Tertinggi (A)" type="number"
                        :value="old('beban_tertinggi_ampere', $trafogi?->beban_tertinggi_ampere)" min="0" step="any" required />

                    <x-stisla.form-input name="beban_rata_ampere" label="Beban Rata-rata (A)" type="number"
                        :value="old('beban_rata_ampere', $trafogi?->beban_rata_ampere)" min="0" step="any" required />

                    <p class="text-muted">Nilai MVA dihitung otomatis saat data disimpan.</p>

                    <a href="{{ route('trafogis.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($gis->isEmpty())>
                        {{ $trafogi ? 'Simpan Perubahan' : 'Simpan Trafo GI' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
