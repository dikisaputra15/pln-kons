@php($title = $kontrak ? 'Ubah Kontrak' : 'Tambah Kontrak')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Kontrak">
                <form method="POST" action="{{ $kontrak ? route('kontraks.update', $kontrak) : route('kontraks.store') }}">
                    @csrf

                    @if ($kontrak)
                        @method('PUT')
                    @endif

                    <x-stisla.form-input name="no_kontrak" label="Nomor Kontrak" type="text"
                        :value="old('no_kontrak', $kontrak?->no_kontrak)" maxlength="255" required />
                    <x-stisla.form-input name="uraian_kontrak" label="Uraian Kontrak" type="text"
                        :value="old('uraian_kontrak', $kontrak?->uraian_kontrak)" maxlength="255" required />

                    <div class="form-group">
                        <label for="jenis_kontrak">Jenis Kontrak</label>
                        <select id="jenis_kontrak" name="jenis_kontrak"
                            @class(['form-control', 'is-invalid' => $errors->has('jenis_kontrak')])
                            @error('jenis_kontrak') aria-invalid="true" aria-describedby="jenis_kontrak-error" @enderror
                            required>
                            <option value="">Pilih Jenis Kontrak</option>
                            @foreach ($jenisKontrak as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_kontrak', $kontrak?->jenis_kontrak) === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_kontrak')
                            <div id="jenis_kontrak-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @php($isNonKhs = old('jenis_kontrak', $kontrak?->jenis_kontrak) === 'NON KHS')
                    <div id="pelaksana-fields" @if (! $isNonKhs) hidden @endif>
                        <x-stisla.form-input name="nama_pelaksana" label="Nama Pelaksana" type="text"
                            :value="old('nama_pelaksana', $kontrak?->nama_pelaksana)" maxlength="255"
                            :required="$isNonKhs" :disabled="! $isNonKhs" />
                    </div>

                    @php($isKhs = old('jenis_kontrak', $kontrak?->jenis_kontrak) === 'KHS')
                    <div id="khs-fields" @if (! $isKhs) hidden @endif>
                        @if ($daftarKhs->isEmpty())
                            <div class="alert alert-info">
                                Tambahkan <a href="{{ route('khs.create') }}">KHS</a> terlebih dahulu agar bisa membuat Kontrak.
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="id_khs">KHS</label>
                            <select id="id_khs" name="id_khs"
                                @class(['form-control', 'is-invalid' => $errors->has('id_khs')])
                                @error('id_khs') aria-invalid="true" aria-describedby="id_khs-error" @enderror
                                @required($isKhs) @disabled(! $isKhs)>
                                <option value="">Pilih KHS</option>
                                @foreach ($daftarKhs as $khs)
                                    <option value="{{ $khs->id }}" @selected(old('id_khs', $kontrak?->id_khs) == $khs->id)>
                                        {{ $khs->keteranganKontrak() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_khs')
                                <div id="id_khs-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @foreach (['id_program' => ['Program', $programs, 'nama_program'], 'id_prk' => ['PRK', $prks, 'nama_prk']] as $field => [$label, $options, $name])
                        <div class="form-group">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <select id="{{ $field }}" name="{{ $field }}"
                                @class(['form-control', 'is-invalid' => $errors->has($field)])>
                                <option value="">Pilih {{ $label }}</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option->id }}" @selected(old($field, $kontrak?->{$field}) == $option->id)
                                        @if ($field === 'id_prk') data-program="{{ $option->id_program }}" @endif>
                                        {{ $option->{$name} }}
                                    </option>
                                @endforeach
                            </select>
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <div class="form-group">
                        <label for="nilai_kontrak">Nilai Kontrak</label>
                        <input id="nilai_kontrak" class="form-control" readonly value="{{ $kontrak?->total_kontrak ?? 0 }}">
                        <small class="form-text">Dihitung dari jumlah harga pada List RAB berjenis Kontrak / KR.</small>
                    </div>

                    <a href="{{ route('kontraks.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $kontrak ? 'Simpan Perubahan' : 'Simpan Kontrak' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
    <script>
        const jenisKontrak = document.getElementById('jenis_kontrak');
        const khs = document.getElementById('id_khs');
        const pelaksana = document.getElementById('nama_pelaksana');
        function updateKhs() {
            const isNonKhs = jenisKontrak.value === 'NON KHS';
            document.getElementById('pelaksana-fields').hidden = !isNonKhs;
            pelaksana.disabled = !isNonKhs;
            pelaksana.required = isNonKhs;
            const isKhs = jenisKontrak.value === 'KHS';
            document.getElementById('khs-fields').hidden = !isKhs;
            khs.disabled = !isKhs;
            khs.required = isKhs;
            if (!isKhs) {
                khs.value = '';
            }
        }
        jenisKontrak.addEventListener('change', updateKhs);
        updateKhs();

        const program = document.getElementById('id_program');
        const prk = document.getElementById('id_prk');
        const [placeholder, ...options] = prk.options;
        function filterPrk() {
            const selected = prk.value;
            const matches = options.filter(option => option.dataset.program === program.value);
            prk.replaceChildren(placeholder, ...matches);
            prk.value = matches.some(option => option.value === selected) ? selected : '';
        }
        program.addEventListener('change', filterPrk);
        filterPrk();
    </script>
</x-stisla.dashboard.layout>
