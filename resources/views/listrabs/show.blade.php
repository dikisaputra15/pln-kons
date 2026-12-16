@php
    $relations = [
        'Nama Unit Induk' => $listrab->unit?->unitInduk?->nama_unit_induk,
        'Nama Unit' => $listrab->unit?->nama_unit,
        'Kontrak' => $listrab->kontrak?->uraian_kontrak,
        'KHS' => $listrab->khs?->nama_khs,
        'Program' => $listrab->program?->nama_program,
        'GI' => $listrab->penyulang?->trafogi?->gi?->nama_gi,
        'Trafo GI' => $listrab->penyulang?->trafogi?->nama_trafo_gi,
        'Penyulang' => $listrab->penyulang?->nama_penyulang,
    ];
@endphp

<x-stisla.dashboard.layout title="Detail List RAB">
    <x-stisla.card title="Relasi">
        <dl class="row mb-0">
            @foreach ($relations as $label => $value)
                <dt class="col-sm-4">{{ $label }}</dt>
                <dd class="col-sm-8">{{ $value ?? '—' }}</dd>
            @endforeach
        </dl>
    </x-stisla.card>

    <x-stisla.card title="Data RAB">
        <dl class="row">
            @foreach (['id', ...$listrab->getFillable(), 'nilai_total', 'created_at', 'updated_at'] as $field)
                <dt class="col-sm-4">{{ $listrab::COST_COLUMNS[$field] ?? str($field)->headline() }}</dt>
                <dd class="col-sm-8 text-break">
                    @if (isset($listrab::COST_COLUMNS[$field]))
                        Rp {{ number_format($listrab->{$field}, 2, ',', '.') }}
                    @elseif ($listrab->{$field} && in_array($field, \App\Models\Listrab::PDF_FIELDS, true))
                        @if (\App\Models\Listrab::isManagedPdf($listrab->{$field}))
                            <a href="{{ route('listrabs.pdf', [$listrab, $field]) }}">Unduh PDF</a>
                        @else
                            {{ $listrab->{$field} }}
                        @endif
                    @else
                        {{ $listrab->{$field} ?? '—' }}
                    @endif
                </dd>
            @endforeach
        </dl>

        <a href="{{ route('listrabs.index') }}" class="btn btn-light">Kembali</a>
        <a href="{{ route('listrabs.edit', $listrab) }}" class="btn btn-primary">Ubah</a>
    </x-stisla.card>
</x-stisla.dashboard.layout>
