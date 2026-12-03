@php($title = $dayapelanggan ? 'Ubah Daya Pelanggan' : 'Tambah Daya Pelanggan')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Daya Pelanggan">
                <form method="POST" action="{{ $dayapelanggan ? route('dayapelanggans.update', $dayapelanggan) : route('dayapelanggans.store') }}">
                    @csrf

                    @if ($dayapelanggan)
                        @method('PUT')
                    @endif

                    <x-stisla.form-input name="id_pelanggan" label="ID Pelanggan" type="text"
                        :value="old('id_pelanggan', $dayapelanggan?->id_pelanggan)" maxlength="255" required />

                    <x-stisla.form-input name="tarif_awal" label="Tarif Awal" type="text"
                        :value="old('tarif_awal', $dayapelanggan?->tarif_awal)" maxlength="255" required />

                    <x-stisla.form-input name="daya_awal" label="Daya Awal (VA)" type="number"
                        :value="old('daya_awal', $dayapelanggan?->daya_awal)" min="0" step="any" required />

                    <x-stisla.form-input name="tarif_akhir" label="Tarif Akhir" type="text"
                        :value="old('tarif_akhir', $dayapelanggan?->tarif_akhir)" maxlength="255" required />

                    <x-stisla.form-input name="daya_akhir" label="Daya Akhir (VA)" type="number"
                        :value="old('daya_akhir', $dayapelanggan?->daya_akhir)" min="0" step="any" required />

                    <a href="{{ route('dayapelanggans.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">{{ $dayapelanggan ? 'Simpan Perubahan' : 'Simpan Daya Pelanggan' }}</button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
