@php($title = $kontrak ? 'Ubah Kontrak' : 'Tambah Kontrak')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Kontrak">
                <form method="POST" action="{{ $kontrak ? route('kontraks.update', $kontrak) : route('kontraks.store') }}">
                    @csrf

                    @if ($kontrak)
                        @method('PUT')
                    @endif

                    @if ($daftarKhs->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('khs.create') }}">KHS</a> terlebih dahulu agar bisa membuat Kontrak.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_khs">KHS</label>
                        <select id="id_khs" name="id_khs"
                            @class(['form-control', 'is-invalid' => $errors->has('id_khs')])
                            @error('id_khs') aria-invalid="true" aria-describedby="id_khs-error" @enderror
                            required>
                            <option value="">Pilih KHS</option>
                            @foreach ($daftarKhs as $khs)
                                <option value="{{ $khs->id }}" @selected(old('id_khs', $kontrak?->id_khs) == $khs->id)>
                                    {{ $khs->nama_khs }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_khs')
                            <div id="id_khs-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="uraian_kontrak" label="Uraian Kontrak" type="text"
                        :value="old('uraian_kontrak', $kontrak?->uraian_kontrak)" maxlength="255" required />

                    <div class="form-group">
                        <label for="jenis_kontrak">Jenis Kontrak</label>
                        <select id="jenis_kontrak" name="jenis_kontrak"
                            @class(['form-control', 'is-invalid' => $errors->has('jenis_kontrak')])
                            @error('jenis_kontrak') aria-invalid="true" aria-describedby="jenis_kontrak-error" @enderror
                            required>
                            <option value="">Pilih Jenis Kontrak</option>
                            @foreach ($jenisKontrak as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_kontrak', $kontrak?->jenis_kontrak) === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_kontrak')
                            <div id="jenis_kontrak-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nilai_kontrak" label="Nilai Kontrak" type="number"
                        :value="old('nilai_kontrak', $kontrak?->nilai_kontrak)" min="0" step="any" required />

                    <a href="{{ route('kontraks.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($daftarKhs->isEmpty())>
                        {{ $kontrak ? 'Simpan Perubahan' : 'Simpan Kontrak' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
