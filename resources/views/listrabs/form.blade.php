@php
    $title = $listrab->exists ? 'Ubah List RAB' : 'Tambah List RAB';
    $relations = [
        'id_unit' => ['Unit', $units->mapWithKeys(fn ($unit) => [
            $unit->id => implode(' / ', array_filter([$unit->unitInduk?->nama_unit_induk, $unit->nama_unit])),
        ])],
        'id_kontrak' => ['Kontrak', $kontraks],
        'id_khs' => ['KHS', $khsOptions],
        'id_program' => ['Program', $programs],
        'id_penyulang' => ['Penyulang', $penyulangs->mapWithKeys(fn ($penyulang) => [
            $penyulang->id => implode(' / ', array_filter([
                $penyulang->trafogi?->gi?->nama_gi,
                $penyulang->trafogi?->nama_trafo_gi,
                $penyulang->nama_penyulang,
            ])),
        ])],
    ];
    $selects = [
        ...$relations,
        ...collect(\App\Models\Listrab::OPTIONS)->mapWithKeys(fn ($options, $name) => [
            $name => [str($name)->headline(), array_combine($options, $options)],
        ])->all(),
    ];
    $fieldGroups = [
        'Pelanggan dan Pekerjaan' => [
            'id_pelanggan' => ['ID Pelanggan', 'text'],
            'id_wo' => ['ID WO', 'text'],
            'nama_pelanggan' => ['Nama Pelanggan', 'text'],
            'nomor_pic' => ['Nomor PIC', 'text'],
            'peruntukan' => ['Peruntukan', 'text'],
            'jumlah' => ['Jumlah', 'number'],
            'delta_daya' => ['Delta Daya', 'number'],
        ],
        'Tanggal dan Nomor Dokumen' => [
            'tgl_permohonan' => ['Tanggal Permohonan', 'date'],
            'tgl_nodin_sar' => ['Tanggal Nodin SAR', 'date'],
            'tgl_survey' => ['Tanggal Survey', 'date'],
            'tgl_reksis' => ['Tanggal REKSIS', 'date'],
            'tgl_wo' => ['Tanggal WO', 'date'],
            'tgl_penyalaan' => ['Tanggal Penyalaan', 'date'],
            'no_nodin_sar' => ['Nomor Nodin SAR', 'text'],
            'no_wo' => ['Nomor WO', 'text'],
            'no_kontrak' => ['Nomor Kontrak', 'text'],
        ],
        'Kelayakan' => [
            'npv' => ['NPV', 'number'],
            'irr' => ['IRR', 'number'],
            'pbp' => ['PBP', 'number'],
            'bcr' => ['BCR', 'number'],
        ],
    ];
@endphp

<x-stisla.dashboard.layout :title="$title">
    <form method="POST" enctype="multipart/form-data"
        action="{{ $listrab->exists ? route('listrabs.update', $listrab) : route('listrabs.store') }}">
        @csrf
        @if ($listrab->exists)
            @method('PUT')
        @endif

        <x-stisla.card title="Relasi dan Status">
            <div class="row">
                @foreach ($selects as $name => [$label, $choices])
                    <div class="form-group col-md-6">
                        <label for="{{ $name }}">{{ $label }}</label>
                        <select id="{{ $name }}" name="{{ $name }}"
                            @class(['form-control', 'is-invalid' => $errors->has($name)])
                            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror required>
                            <option value="">Pilih {{ $label }}</option>
                            @foreach ($choices as $value => $text)
                                <option value="{{ $value }}" @selected((string) old($name, $listrab->{$name}) === (string) $value)>{{ $text }}</option>
                            @endforeach
                        </select>
                        @error($name)
                            <div id="{{ $name }}-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
        </x-stisla.card>

        @foreach ($fieldGroups as $group => $fields)
            <x-stisla.card :title="$group">
                <div class="row">
                    @foreach ($fields as $name => [$label, $type])
                        <div class="col-md-6 col-lg-4">
                            <x-stisla.form-input :name="$name" :label="$label" :type="$type"
                                :value="old($name, $listrab->{$name})"
                                :maxlength="$type === 'text' ? 255 : null"
                                :step="$type === 'number' ? ($name === 'jumlah' ? '1' : 'any') : null" required />
                        </div>
                    @endforeach
                </div>
                @if (isset($fields['nama_pelanggan']))
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" maxlength="16000"
                            @class(['form-control', 'is-invalid' => $errors->has('alamat')])
                            @error('alamat') aria-invalid="true" aria-describedby="alamat-error" @enderror
                            required>{{ old('alamat', $listrab->alamat) }}</textarea>
                        @error('alamat')
                            <div id="alamat-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
            </x-stisla.card>
        @endforeach

        <x-stisla.card title="Nilai RAB">
            <div class="row" id="rab-costs">
                @foreach ($listrab::COST_FIELDS as $name => $label)
                    <div class="col-md-6 col-lg-3">
                        <x-stisla.form-input :name="$name" :label="$label.' (Rp)'"
                            type="number" min="0" max="9999999999999.99" step="0.01"
                            :value="old($name, $listrab->{$name} ?? 0)" required />
                    </div>
                @endforeach
                <div class="col-md-6 col-lg-3">
                    <x-stisla.form-input name="nilai_total" label="Nilai Total"
                        :value="'Rp '.number_format($listrab->nilai_total ?? 0, 2, ',', '.')" readonly />
                </div>
            </div>
        </x-stisla.card>

        <x-stisla.card title="Lampiran PDF">
            <p class="text-muted">Lampiran opsional. Ukuran maksimal 10 MB per file.</p>
            <div class="row">
                @foreach (\App\Models\Listrab::PDF_FIELDS as $field)
                    <div class="col-md-6">
                        <x-stisla.form-input :name="$field" :label="str($field)->headline()"
                            type="file" accept=".pdf,application/pdf" />
                        @if ($listrab->{$field})
                            <p class="text-muted">Sudah terisi. Pilih file untuk menggantinya.</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <a href="{{ route('listrabs.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </x-stisla.card>
    </form>

    <script>
        const costs = document.getElementById('rab-costs');
        const amounts = costs.querySelectorAll('input[type="number"]');
        const rupiah = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        function updateRabTotal() {
            let cents = 0;
            amounts.forEach(input => cents += Math.round((input.valueAsNumber || 0) * 100));
            document.getElementById('nilai_total').value = 'Rp ' + rupiah.format(cents / 100);
        }

        costs.addEventListener('input', updateRabTotal);
        updateRabTotal();
    </script>
</x-stisla.dashboard.layout>
