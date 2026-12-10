@php($title = $kontrakmaterial ? 'Ubah Kontrak Material' : 'Tambah Kontrak Material')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Kontrak Material">
                <form method="POST" action="{{ $kontrakmaterial ? route('kontrakmaterials.update', $kontrakmaterial) : route('kontrakmaterials.store') }}">
                    @csrf

                    @if ($kontrakmaterial)
                        @method('PUT')
                    @endif

                    @foreach ([
                        'id_material' => ['Material', $stokmaterials, 'stokmaterials.create'],
                        'id_pelaksana' => ['Pelaksana', $pelaksanas, 'pelaksanas.create'],
                        'id_satuan' => ['Satuan', $satuans, 'satuans.create'],
                    ] as $field => [$label, $options, $createRoute])
                        <div class="form-group">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <select id="{{ $field }}" name="{{ $field }}"
                                @class(['form-control', 'is-invalid' => $errors->has($field)])
                                @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                                required>
                                <option value="">Pilih {{ $label }}</option>
                                @foreach ($options as $id => $name)
                                    <option value="{{ $id }}" @selected(old($field, $kontrakmaterial?->{$field}) == $id)>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error($field)
                                <div id="{{ $field }}-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($options->isEmpty())
                                <small class="form-text"><a href="{{ route($createRoute) }}">Tambah {{ $label }}</a> terlebih dahulu.</small>
                            @endif
                        </div>
                    @endforeach

                    <x-stisla.form-input name="volume" label="Volume" type="number"
                        :value="old('volume', $kontrakmaterial?->volume)" min="0" step="any" required />

                    <x-stisla.form-input name="tgl_aktif" label="Tanggal Aktif" type="date"
                        :value="old('tgl_aktif', $kontrakmaterial?->tgl_aktif)" required />

                    <x-stisla.form-input name="tgl_berakhir" label="Tanggal Berakhir" type="date"
                        :value="old('tgl_berakhir', $kontrakmaterial?->tgl_berakhir)" required />

                    <x-stisla.form-input name="tgl_terkirim" label="Tanggal Terkirim" type="date"
                        :value="old('tgl_terkirim', $kontrakmaterial?->tgl_terkirim)" required />

                    <a href="{{ route('kontrakmaterials.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary"
                        @disabled($stokmaterials->isEmpty() || $pelaksanas->isEmpty() || $satuans->isEmpty())>
                        {{ $kontrakmaterial ? 'Simpan Perubahan' : 'Simpan Kontrak Material' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
