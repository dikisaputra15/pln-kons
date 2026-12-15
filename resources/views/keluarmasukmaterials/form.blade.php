@php($title = $keluarmasukmaterial ? 'Ubah Keluar Masuk Material' : 'Tambah Keluar Masuk Material')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Keluar Masuk Material">
                <form method="POST" action="{{ $keluarmasukmaterial ? route('keluarmasukmaterials.update', $keluarmasukmaterial) : route('keluarmasukmaterials.store') }}">
                    @csrf

                    @if ($keluarmasukmaterial)
                        @method('PUT')
                    @endif

                    @foreach ([
                        'id_kontrak_material' => ['Kontrak Material', $kontrakmaterials, 'kontrakmaterials.create'],
                        'id_list_rab' => ['List RAB', $listrabs, 'listrabs.create'],
                        'jenis' => ['Jenis', array_combine($jenisOptions, $jenisOptions), null],
                    ] as $field => [$label, $options, $createRoute])
                        @php($selected = old($field, $keluarmasukmaterial?->{$field}))
                        <div class="form-group">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <select id="{{ $field }}" name="{{ $field }}"
                                @class(['form-control', 'is-invalid' => $errors->has($field)])
                                @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                                required>
                                <option value="">Pilih {{ $label }}</option>
                                @foreach ($options as $id => $name)
                                    <option value="{{ $id }}" @selected(is_scalar($selected) && (string) $id === (string) $selected)>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error($field)
                                <div id="{{ $field }}-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($createRoute && $options->isEmpty())
                                <small class="form-text"><a href="{{ route($createRoute) }}">Tambah {{ $label }}</a> terlebih dahulu.</small>
                            @endif
                        </div>
                        @if ($field === 'id_kontrak_material')
                            <div class="form-group">
                                <label for="satuan">Satuan</label>
                                <input class="form-control" id="satuan" readonly placeholder="Pilih Kontrak Material">
                            </div>
                        @endif
                    @endforeach

                    <div class="form-group">
                        <label for="keluar_masuk">Keluar/Masuk</label>
                        <input class="form-control" id="keluar_masuk" readonly placeholder="Pilih Jenis">
                    </div>

                    <x-stisla.form-input name="volume" label="Volume" type="number"
                        :value="old('volume', $keluarmasukmaterial?->volume)" min="0" step="any" required />

                    <x-stisla.form-input name="tgl_keluar_masuk" label="Tanggal Keluar/Masuk" type="date"
                        :value="old('tgl_keluar_masuk', $keluarmasukmaterial?->tgl_keluar_masuk)" required />

                    <a href="{{ route('keluarmasukmaterials.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary"
                        @disabled($kontrakmaterials->isEmpty() || $listrabs->isEmpty())>
                        {{ $keluarmasukmaterial ? 'Simpan Perubahan' : 'Simpan Keluar Masuk Material' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
    <script>
        function bindMaterialField(sourceId, targetId, values) {
            const source = document.getElementById(sourceId);
            const target = document.getElementById(targetId);
            const update = () => target.value = values[source.value] ?? '';
            source.addEventListener('change', update);
            update();
        }

        bindMaterialField('id_kontrak_material', 'satuan', @js($satuanByContract));
        bindMaterialField('jenis', 'keluar_masuk', @js($arahPerJenis));
    </script>
</x-stisla.dashboard.layout>
