@php($title = $pelaksana ? 'Ubah Pelaksana' : 'Tambah Pelaksana')

<x-stisla.dashboard.layout :title="$title">
    <div class="row">
        <div class="col-12 col-lg-7">
            <x-stisla.card title="Data Pelaksana">
                <form method="POST" action="{{ $pelaksana ? route('pelaksanas.update', $pelaksana) : route('pelaksanas.store') }}">
                    @csrf

                    @if ($pelaksana)
                        @method('PUT')
                    @endif

                    <x-stisla.form-input name="nama_pelaksana" label="Nama Pelaksana" type="text"
                        :value="old('nama_pelaksana', $pelaksana?->nama_pelaksana)" maxlength="255" required />

                    <a href="{{ route('pelaksanas.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $pelaksana ? 'Simpan Perubahan' : 'Simpan Pelaksana' }}
                    </button>
                </form>
            </x-stisla.card>
        </div>
    </div>
</x-stisla.dashboard.layout>
