@php($title = $item ? 'Ubah Item' : 'Tambah Item')

<x-stisla.dashboard.layout :title="$title">
    <x-stisla.card title="Data Item">
        <form method="POST" action="{{ $item ? route('items.update', $item) : route('items.store') }}">
            @csrf

            @if ($item)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-12">
                    <x-stisla.form-input name="uraian_item" label="Uraian Item (opsional)" type="text"
                        :value="old('uraian_item', $item?->uraian_item)" maxlength="255" />
                </div>
                @foreach ($pilihanRelasi as $field => ['label' => $label, 'options' => $options])
                    <div class="form-group col-12 col-md-6">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <select id="{{ $field }}" name="{{ $field }}"
                            @class(['form-control', 'is-invalid' => $errors->has($field)])
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                            required>
                            <option value="">{{ $options->isEmpty() ? 'Belum ada data '.$label : 'Pilih '.$label }}</option>
                            @foreach ($options as $id => $name)
                                <option value="{{ $id }}" @selected(old($field, $item?->{$field}) == $id)>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error($field)
                            <div id="{{ $field }}-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach

                <div class="col-12 col-md-6">
                    <x-stisla.form-input name="harga_satuan_analisa" label="Harga Satuan Analisa" type="number"
                        :value="old('harga_satuan_analisa', $item?->harga_satuan_analisa)"
                        min="0" max="999999.99" step="0.01" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-stisla.form-input name="harga_satuan_kontrak" label="Harga Satuan Kontrak" type="number"
                        :value="old('harga_satuan_kontrak', $item?->harga_satuan_kontrak)"
                        min="0" max="999999.99" step="0.01" required />
                </div>
            </div>

            <a href="{{ route('items.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary">
                {{ $item ? 'Simpan Perubahan' : 'Simpan Item' }}
            </button>
        </form>
    </x-stisla.card>
</x-stisla.dashboard.layout>
