@php($title = $gardudistribusi ? 'Ubah Gardu Distribusi' : 'Tambah Gardu Distribusi')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Gardu Distribusi">
                <form method="POST" action="{{ $gardudistribusi ? route('gardudistribusis.update', $gardudistribusi) : route('gardudistribusis.store') }}">
                    @csrf

                    @if ($gardudistribusi)
                        @method('PUT')
                    @endif

                    @if ($penyulangs->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('penyulangs.create') }}">Penyulang</a> terlebih dahulu agar bisa menambahkan Gardu Distribusi.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_penyulang">Penyulang</label>
                        <select id="id_penyulang" name="id_penyulang"
                            @class(['form-control', 'is-invalid' => $errors->has('id_penyulang')])
                            @error('id_penyulang') aria-invalid="true" aria-describedby="id_penyulang-error" @enderror
                            required>
                            <option value="">Pilih Penyulang</option>
                            @foreach ($penyulangs as $penyulang)
                                <option value="{{ $penyulang->id }}" @selected(old('id_penyulang', $gardudistribusi?->id_penyulang) == $penyulang->id)>
                                    {{ $penyulang->nama_penyulang }} ({{ $penyulang->trafogi?->gi?->nama_gi ?? '—' }} / {{ $penyulang->trafogi?->nama_trafo_gi ?? '—' }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_penyulang')
                            <div id="id_penyulang-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_gardu" label="Nama Gardu" type="text"
                        :value="old('nama_gardu', $gardudistribusi?->nama_gardu)" maxlength="255" required />

                    <div class="form-group">
                        <label for="jenis">Jenis Gardu</label>
                        <select id="jenis" name="jenis"
                            @class(['form-control', 'is-invalid' => $errors->has('jenis')])
                            @error('jenis') aria-invalid="true" aria-describedby="jenis-error" @enderror
                            required>
                            <option value="">Pilih Jenis Gardu</option>
                            @foreach ($jenisGardu as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis', $gardudistribusi?->jenis) === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis')
                            <div id="jenis-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="kapasitas_kva" label="Kapasitas (kVA)" type="number"
                        :value="old('kapasitas_kva', $gardudistribusi?->kapasitas_kva)" min="0" step="any" required />

                    <x-stisla.form-input name="beban_terakhir" label="Beban Terakhir (kVA)" type="number"
                        :value="old('beban_terakhir', $gardudistribusi?->beban_terakhir)" min="0" step="any" required />

                    <x-stisla.form-input name="kapasitas_phbtr" label="Kapasitas PHBTR" type="number"
                        :value="old('kapasitas_phbtr', $gardudistribusi?->kapasitas_phbtr)" min="0" step="any" required />

                    <x-stisla.form-input name="phbtr_terpakai" label="PHBTR Terpakai" type="number"
                        :value="old('phbtr_terpakai', $gardudistribusi?->phbtr_terpakai)" min="0" step="any" required />

                    <p class="text-muted">Kapasitas dan beban terakhir dalam ampere dihitung otomatis saat data disimpan.</p>

                    <a href="{{ route('gardudistribusis.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($penyulangs->isEmpty())>
                        {{ $gardudistribusi ? 'Simpan Perubahan' : 'Simpan Gardu Distribusi' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
