@php($title = $penyulang ? 'Ubah Penyulang' : 'Tambah Penyulang')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Penyulang">
                <form method="POST" action="{{ $penyulang ? route('penyulangs.update', $penyulang) : route('penyulangs.store') }}">
                    @csrf

                    @if ($penyulang)
                        @method('PUT')
                    @endif

                    @if ($trafogis->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('trafogis.create') }}">Trafo GI</a> terlebih dahulu agar bisa menambahkan Penyulang.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_gi">Nama GI</label>
                        <select id="id_gi" name="id_gi"
                            @class(['form-control', 'is-invalid' => $errors->has('id_gi')])
                            @error('id_gi') aria-invalid="true" aria-describedby="id_gi-error" @enderror
                            required>
                            <option value="">Pilih Nama GI</option>
                            @foreach ($gis as $gi)
                                <option value="{{ $gi->id }}" @selected(old('id_gi', $penyulang?->trafogi?->id_gi) == $gi->id)>
                                    {{ $gi->nama_gi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_gi')
                            <div id="id_gi-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_trafo_gi">Trafo GI</label>
                        <select id="id_trafo_gi" name="id_trafo_gi"
                            @class(['form-control', 'is-invalid' => $errors->has('id_trafo_gi')])
                            @error('id_trafo_gi') aria-invalid="true" aria-describedby="id_trafo_gi-error" @enderror
                            required>
                            <option value="">Pilih Trafo GI</option>
                            @foreach ($trafogis as $trafogi)
                                <option data-gi="{{ $trafogi->id_gi }}" value="{{ $trafogi->id }}" @selected(old('id_trafo_gi', $penyulang?->id_trafo_gi) == $trafogi->id)>
                                    {{ $trafogi->nama_trafo_gi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_trafo_gi')
                            <div id="id_trafo_gi-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_penyulang" label="Nama Penyulang" type="text"
                        :value="old('nama_penyulang', $penyulang?->nama_penyulang)" maxlength="255" required />

                    <div class="form-group">
                        <label for="jenis_penyulang">Jenis Penyulang</label>
                        <select id="jenis_penyulang" name="jenis_penyulang"
                            @class(['form-control', 'is-invalid' => $errors->has('jenis_penyulang')])
                            @error('jenis_penyulang') aria-invalid="true" aria-describedby="jenis_penyulang-error" @enderror
                            required>
                            <option value="">Pilih Jenis Penyulang</option>
                            @foreach ($jenisPenyulang as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_penyulang', $penyulang?->jenis_penyulang) === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_penyulang')
                            <div id="jenis_penyulang-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="kapasitas_ampere" label="Kapasitas (A)" type="number"
                        :value="old('kapasitas_ampere', $penyulang?->kapasitas_ampere)" min="0" step="any" required />

                    <x-stisla.form-input name="beban_tertinggi_ampere" label="Beban Tertinggi (A)" type="number"
                        :value="old('beban_tertinggi_ampere', $penyulang?->beban_tertinggi_ampere)" min="0" step="any" required />

                    <x-stisla.form-input name="beban_rata_ampere" label="Beban Rata-rata (A)" type="number"
                        :value="old('beban_rata_ampere', $penyulang?->beban_rata_ampere)" min="0" step="any" required />

                    <p class="text-muted">Nilai MVA dihitung otomatis saat data disimpan.</p>

                    <a href="{{ route('penyulangs.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($trafogis->isEmpty())>
                        {{ $penyulang ? 'Simpan Perubahan' : 'Simpan Penyulang' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
    <script>
        const giSelect = document.getElementById('id_gi');
        const trafoSelect = document.getElementById('id_trafo_gi');
        const [placeholder, ...trafos] = trafoSelect.options;

        function filterTrafos() {
            const selectedTrafo = trafoSelect.value;
            const matches = trafos.filter(option => option.dataset.gi === giSelect.value);
            trafoSelect.replaceChildren(placeholder, ...matches);
            trafoSelect.value = matches.some(option => option.value === selectedTrafo) ? selectedTrafo : '';
            trafoSelect.disabled = !giSelect.value;
            placeholder.textContent = giSelect.value ? 'Pilih Trafo GI' : 'Pilih GI terlebih dahulu';
        }

        giSelect.addEventListener('change', filterTrafos);
        filterTrafos();
    </script>
</x-stisla.dashboard.layout>
