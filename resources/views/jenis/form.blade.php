@php($title = $jenis ? 'Ubah Jenis' : 'Tambah Jenis')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Jenis">
                <form method="POST" action="{{ $jenis ? route('jenis.update', $jenis) : route('jenis.store') }}">
                    @csrf

                    @if ($jenis)
                        @method('PUT')
                    @endif

                    <x-stisla.form-input name="nama_jenis" label="Nama Jenis" type="text"
                        :value="old('nama_jenis', $jenis?->nama_jenis)" maxlength="255" required />

                    <a href="{{ route('jenis.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $jenis ? 'Simpan Perubahan' : 'Simpan Jenis' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
