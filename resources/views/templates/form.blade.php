@php($title = $template ? 'Ubah Template' : 'Tambah Template')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Template">
                <form method="POST" action="{{ $template ? route('templates.update', $template) : route('templates.store') }}">
                    @csrf

                    @if ($template)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="id_list_template">List Template</label>
                        <select id="id_list_template" name="id_list_template"
                            @class(['form-control', 'is-invalid' => $errors->has('id_list_template')])
                            @error('id_list_template') aria-invalid="true" aria-describedby="id_list_template-error" @enderror
                            required>
                            <option value="">Pilih List Template</option>
                            @foreach ($listtemplates as $listtemplate)
                                <option value="{{ $listtemplate->id }}" @selected(old('id_list_template', $template?->id_list_template) == $listtemplate->id)>
                                    {{ $listtemplate->uraian_template }} ({{ $listtemplate->satuan->nama_satuan }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_list_template')
                            <div id="id_list_template-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($listtemplates->isEmpty())
                            <small class="form-text"><a href="{{ route('listtemplates.create') }}">Tambahkan List Template terlebih dahulu</a></small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="id_item">Item</label>
                        <select id="id_item" name="id_item"
                            @class(['form-control', 'is-invalid' => $errors->has('id_item')])
                            @error('id_item') aria-invalid="true" aria-describedby="id_item-error" @enderror
                            required>
                            <option value="">Pilih Item</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected(old('id_item', $template?->id_item) == $item->id)>
                                    #{{ $item->id }} · {{ $item->uraian_item ?? $item->subJenisPekerjaan->subjenis_pekerjaan }} ({{ $item->unit->nama_unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_item')
                            <div id="id_item-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($items->isEmpty())
                            <small class="form-text"><a href="{{ route('items.create') }}">Tambahkan Item terlebih dahulu</a></small>
                        @endif
                    </div>

                    <x-stisla.form-input name="koefisien" label="Koefisien" type="number"
                        :value="old('koefisien', $template?->koefisien)"
                        min="0" max="999999.99" step="0.01" required />

                    <x-stisla.form-input name="harga_satuan_item" label="Harga Satuan Item" type="number"
                        :value="old('harga_satuan_item', $template?->harga_satuan_item)"
                        min="0" max="999999.99" step="0.01" required />

                    <a href="{{ route('templates.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($listtemplates->isEmpty() || $items->isEmpty())>
                        {{ $template ? 'Simpan Perubahan' : 'Simpan Template' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
