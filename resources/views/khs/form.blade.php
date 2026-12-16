@php($title = $khs ? 'Ubah KHS' : 'Tambah KHS')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data KHS">
                <form method="POST" action="{{ $khs ? route('khs.update', $khs) : route('khs.store') }}">
                    @csrf

                    @if ($khs)
                        @method('PUT')
                    @endif

                    @if ($pelaksanas->isEmpty())
                        <div class="alert alert-info">
                            Tambahkan <a href="{{ route('pelaksanas.create') }}">Pelaksana</a> terlebih dahulu agar bisa membuat KHS.
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="id_pelaksana">Pelaksana</label>
                        <select id="id_pelaksana" name="id_pelaksana"
                            @class(['form-control', 'is-invalid' => $errors->has('id_pelaksana')])
                            @error('id_pelaksana') aria-invalid="true" aria-describedby="id_pelaksana-error" @enderror
                            required>
                            <option value="">Pilih Pelaksana</option>
                            @foreach ($pelaksanas as $pelaksana)
                                <option value="{{ $pelaksana->id }}" @selected(old('id_pelaksana', $khs?->id_pelaksana) == $pelaksana->id)>
                                    {{ $pelaksana->nama_pelaksana }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pelaksana')
                            <div id="id_pelaksana-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-stisla.form-input name="nama_khs" label="Nama KHS" type="text"
                        :value="old('nama_khs', $khs?->nama_khs)" maxlength="255" required />
                    <x-stisla.form-input name="no_kontrak" label="Nomor Kontrak" type="text"
                        :value="old('no_kontrak', $khs?->no_kontrak)" maxlength="255" required />

                    <x-stisla.form-input name="pagu_khs" label="Pagu KHS (Rp)" type="text" inputmode="decimal"
                        :value="old('pagu_khs', $khs ? number_format($khs->pagu_khs, 2, ',', '.') : '')"
                        placeholder="1.500.000,00" required />

                    <div class="form-group">
                        <label for="total_nilai_kontrak">Total Nilai Kontrak</label>
                        <input id="total_nilai_kontrak" class="form-control" readonly
                            value="Rp {{ number_format($khs?->totalNilaiKontrak() ?? 0, 2, ',', '.') }}">
                    </div>

                    <a href="{{ route('khs.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($pelaksanas->isEmpty())>
                        {{ $khs ? 'Simpan Perubahan' : 'Simpan KHS' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
