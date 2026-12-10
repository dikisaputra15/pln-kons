@php($title = $stokmaterial ? 'Ubah Stok Material' : 'Tambah Stok Material')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Stok Material">
                <form method="POST" action="{{ $stokmaterial ? route('stokmaterials.update', $stokmaterial) : route('stokmaterials.store') }}">
                    @csrf

                    @if ($stokmaterial)
                        @method('PUT')
                    @endif

                    @if ($satuans->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('satuans.create') }}">Satuan</a> terlebih dahulu agar bisa membuat Stok Material.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_satuan">Satuan</label>
                        <select id="id_satuan" name="id_satuan"
                            @class(['form-control', 'is-invalid' => $errors->has('id_satuan')])
                            @error('id_satuan') aria-invalid="true" aria-describedby="id_satuan-error" @enderror
                            required>
                            <option value="">Pilih Satuan</option>
                            @foreach ($satuans as $satuan)
                                <option value="{{ $satuan->id }}" @selected(old('id_satuan', $stokmaterial?->id_satuan) == $satuan->id)>
                                    {{ $satuan->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_satuan')
                            <div id="id_satuan-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_material" label="Nama Material" type="text"
                        :value="old('nama_material', $stokmaterial?->nama_material)" maxlength="255" required />

                    <x-stisla.form-input name="stok_sap" label="Stok SAP" type="text"
                        :value="old('stok_sap', $stokmaterial?->stok_sap)" maxlength="255" />

                    <x-stisla.form-input name="stok_fisik" label="Stok Fisik" type="text"
                        :value="old('stok_fisik', $stokmaterial?->stok_fisik)" maxlength="255" />

                    <x-stisla.form-input name="kebutuhan_jangka_panjang" label="Kebutuhan Jangka Panjang" type="text"
                        :value="old('kebutuhan_jangka_panjang', $stokmaterial?->kebutuhan_jangka_panjang)" maxlength="255" />

                    <x-stisla.form-input name="kebutuhan_jangka_pendek" label="Kebutuhan Jangka Pendek" type="text"
                        :value="old('kebutuhan_jangka_pendek', $stokmaterial?->kebutuhan_jangka_pendek)" maxlength="255" />

                    <a href="{{ route('stokmaterials.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($satuans->isEmpty())>
                        {{ $stokmaterial ? 'Simpan Perubahan' : 'Simpan Stok Material' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
