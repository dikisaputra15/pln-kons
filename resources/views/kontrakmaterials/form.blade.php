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
                        'id_pelaksana' => ['Penyedia', $pelaksanas, 'pelaksanas.create'],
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

                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input id="satuan" class="form-control" readonly placeholder="Pilih Material">
                    </div>

                    <x-stisla.form-input name="volume" label="Volume" type="number"
                        :value="old('volume', $kontrakmaterial?->volume)" min="0" step="any" required />

                    <x-stisla.form-input name="tgl_aktif" label="Tanggal Aktif" type="date"
                        :value="old('tgl_aktif', $kontrakmaterial?->tgl_aktif)" required />

                    <x-stisla.form-input name="tgl_berakhir" label="Tanggal Berakhir" type="date"
                        :value="old('tgl_berakhir', $kontrakmaterial?->tgl_berakhir)" required />

                    <div class="form-group">
                        <label for="tanggal_pengiriman">Tanggal Pengiriman</label>
                        <input id="tanggal_pengiriman" class="form-control" readonly
                            value="{{ $kontrakmaterial?->transaksiTerakhir?->tgl_keluar_masuk }}" placeholder="Diambil dari tabel Keluar Masuk Material">
                    </div>

                    <a href="{{ route('kontrakmaterials.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary"
                        @disabled($stokmaterials->isEmpty() || $pelaksanas->isEmpty())>
                        {{ $kontrakmaterial ? 'Simpan Perubahan' : 'Simpan Kontrak Material' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
    <script>
        const materialSelect = document.getElementById('id_material');
        const satuanByMaterial = @js($satuanByMaterial);
        function updateSatuan() {
            document.getElementById('satuan').value = satuanByMaterial[materialSelect.value] ?? '';
        }
        materialSelect.addEventListener('change', updateSatuan);
        updateSatuan();
    </script>
</x-stisla.dashboard.layout>
