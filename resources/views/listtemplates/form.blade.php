@php($title = $listtemplate ? 'Ubah List Template' : 'Tambah List Template')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data List Template">
                <form method="POST" action="{{ $listtemplate ? route('listtemplates.update', $listtemplate) : route('listtemplates.store') }}">
                    @csrf

                    @if ($listtemplate)
                        @method('PUT')
                    @endif

                    @if ($kategoris->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('kategoris.create') }}">Kategori</a> terlebih dahulu agar bisa membuat List Template.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_kategori">Kategori</label>
                        <select id="id_kategori" name="id_kategori"
                            @class(['form-control', 'is-invalid' => $errors->has('id_kategori')])
                            @error('id_kategori') aria-invalid="true" aria-describedby="id_kategori-error" @enderror
                            required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('id_kategori', $listtemplate?->id_kategori) == $kategori->id)>
                                    {{ $kategori->kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <div id="id_kategori-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($satuans->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('satuans.create') }}">Satuan</a> terlebih dahulu agar bisa membuat List Template.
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
                                <option value="{{ $satuan->id }}" @selected(old('id_satuan', $listtemplate?->id_satuan) == $satuan->id)>
                                    {{ $satuan->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_satuan')
                            <div id="id_satuan-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="uraian_template" label="Uraian Template" type="text"
                        :value="old('uraian_template', $listtemplate?->uraian_template)" maxlength="255" required />

                    <a href="{{ route('listtemplates.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($kategoris->isEmpty() || $satuans->isEmpty())>
                        {{ $listtemplate ? 'Simpan Perubahan' : 'Simpan List Template' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
