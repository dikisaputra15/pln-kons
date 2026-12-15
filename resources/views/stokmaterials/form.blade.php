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

                    <div class="form-group">
                        <label for="nama_material">Nama Material</label>
                        <select id="nama_material" name="nama_material"
                            @class(['form-control', 'is-invalid' => $errors->has('nama_material')])
                            @error('nama_material') aria-invalid="true" aria-describedby="nama_material-error" @enderror
                            required>
                            <option value="">Pilih Nama Material</option>
                            @foreach ($materialNames as $name)
                                <option value="{{ $name }}" @selected(old('nama_material', $stokmaterial?->nama_material) === $name)>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('nama_material')
                            <div id="nama_material-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($materialNames->isEmpty())
                            <small class="form-text">Tambahkan <a href="{{ route('items.create') }}">Item</a> berjenis Material terlebih dahulu.</small>
                        @endif
                    </div>

                    <x-stisla.form-input name="stok_sap" label="Stok SAP" type="text"
                        :value="old('stok_sap', $stokmaterial?->stok_sap)" maxlength="255" />

                    <x-stisla.form-input name="stok_fisik" label="Stok Fisik" type="text"
                        :value="old('stok_fisik', $stokmaterial?->stok_fisik)" maxlength="255" />

                    <x-stisla.form-input name="kebutuhan_jangka_panjang" label="Kebutuhan Jangka Panjang" type="text"
                        :value="old('kebutuhan_jangka_panjang', $stokmaterial?->kebutuhan_jangka_panjang)" maxlength="255" />

                    <x-stisla.form-input name="kebutuhan_jangka_pendek" label="Kebutuhan Jangka Pendek" type="text"
                        :value="old('kebutuhan_jangka_pendek', $stokmaterial?->kebutuhan_jangka_pendek)" maxlength="255" />

                    <a href="{{ route('stokmaterials.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($satuans->isEmpty() || $materialNames->isEmpty())>
                        {{ $stokmaterial ? 'Simpan Perubahan' : 'Simpan Stok Material' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
