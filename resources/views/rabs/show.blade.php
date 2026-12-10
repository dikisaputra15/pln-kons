@php
    $item = $rab->item;
    $relations = [
        'Nama Pelanggan' => $rab->listRab?->nama_pelanggan,
        'ID WO' => $rab->listRab?->id_wo,
        'Uraian Item' => $item?->uraian_item,
        'Jenis Item' => $item?->jenis?->nama_jenis,
        'Nama Program' => $rab->prk?->program?->nama_program,
        'PRK' => $rab->prk?->nama_prk,
        'KHS' => $item?->khs?->nama_khs,
        'Kontrak' => $rab->kontrak?->uraian_kontrak,
        'Satuan Item' => $item?->satuan?->nama_satuan,
        'Harga Satuan Analisa' => $item?->harga_satuan_analisa,
        'Harga Satuan Kontrak' => $item?->harga_satuan_kontrak,
        'Kategori Item' => $item?->jenisPekerjaan?->kategori?->kategori,
        'Jenis Pekerjaan Item' => $item?->jenisPekerjaan?->jenis_pekerjaan,
        'Sub Jenis Pekerjaan Item' => $item?->subJenisPekerjaan?->subjenis_pekerjaan,
        'Jenis Pengadaan' => $item?->jenisPengadaan?->jenis_pengadaan,
        'Unit Induk' => $item?->unit?->unitInduk?->nama_unit_induk,
        'Unit' => $item?->unit?->nama_unit,
    ];
@endphp

<x-stisla.dashboard.layout title="Detail RAB">
    <x-stisla.card title="Relasi RAB">
        <dl class="row mb-0">
            @foreach ($relations as $label => $value)
                <dt class="col-sm-4">{{ $label }}</dt>
                <dd class="col-sm-8 text-break">{{ $value ?? '—' }}</dd>
            @endforeach
        </dl>
    </x-stisla.card>

    <x-stisla.card title="Data RAB">
        <dl class="row">
            @foreach (['id', ...$rab->getFillable(), 'created_at', 'updated_at'] as $field)
                <dt class="col-sm-4">{{ str($field)->headline()->replace(['Id', 'Rab', 'Khs', 'Wo', 'Prk'], ['ID', 'RAB', 'KHS', 'WO', 'PRK']) }}</dt>
                <dd class="col-sm-8">{{ $rab->{$field} ?? '—' }}</dd>
            @endforeach
        </dl>

        <a href="{{ route('rabs.index') }}" class="btn btn-light">Kembali</a>
        <a href="{{ route('rabs.edit', $rab) }}" class="btn btn-primary">Ubah</a>
    </x-stisla.card>
</x-stisla.dashboard.layout>
