@php
    $title = $rab->exists ? 'Ubah RAB' : 'Tambah RAB';
    $selects = [
        'id_list_rab' => ['List RAB', $listRabs->mapWithKeys(fn ($listRab) => [
            $listRab->id => $listRab->nama_pelanggan . ' / WO ' . $listRab->id_wo,
        ]), 'listrabs.create'],
        'id_item' => ['Item', $items, 'items.create'],
        'id_prk' => ['PRK', $prks->mapWithKeys(fn ($prk) => [
            $prk->id => implode(' / ', array_filter([$prk->program?->nama_program, $prk->nama_prk])),
        ]), 'prks.create'],
        'id_kontrak' => ['Kontrak', $kontraks, 'kontraks.create'],
    ];
@endphp

<x-stisla.dashboard.layout :title="$title">
    <form method="POST" action="{{ $rab->exists ? route('rabs.update', $rab) : route('rabs.store') }}">
        @csrf
        @if ($rab->exists)
            @method('PUT')
        @endif

        <x-stisla.card title="Relasi RAB">
            <div class="row">
                @foreach ($selects as $field => [$label, $options, $createRoute])
                    <div class="form-group col-md-6">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <select id="{{ $field }}" name="{{ $field }}"
                            @class(['form-control', 'is-invalid' => $errors->has($field)])
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror required>
                            <option value="">Pilih {{ $label }}</option>
                            @foreach ($options as $id => $option)
                                <option value="{{ $id }}" @selected((string) old($field, $rab->{$field}) === (string) $id)>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error($field)
                            <div id="{{ $field }}-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($options->isEmpty())
                            <small class="form-text"><a href="{{ route($createRoute) }}">Tambahkan {{ $label }} terlebih dahulu.</a></small>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-stisla.card>

        <x-stisla.card title="Volume dan Harga">
            <div class="row">
                @foreach (\App\Models\Rab::AMOUNT_FIELDS as $field)
                    <div class="col-md-6 col-lg-4">
                        <x-stisla.form-input :name="$field" :label="str($field)->headline()->replace(['Khs', 'Wo'], ['KHS', 'WO'])"
                            type="number" step="any" :value="old($field, $rab->{$field})" required />
                    </div>
                @endforeach
            </div>

            <a href="{{ route('rabs.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </x-stisla.card>
    </form>
</x-stisla.dashboard.layout>
