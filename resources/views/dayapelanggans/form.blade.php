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

                    @if ($listrabs->isEmpty() || $dayas->isEmpty())
                        <div class="alert alert-info">Lengkapi data List RAB dan Daya terlebih dahulu.</div>
                    @endif

                    <div class="form-group">
                        <label for="id_list_rab">ID Pelanggan</label>
                        <select id="id_list_rab" name="id_list_rab" required
                            @class(['form-control', 'is-invalid' => $errors->has('id_list_rab')])>
                            <option value="">Pilih ID Pelanggan</option>
                            @foreach ($listrabs as $list)
                                <option value="{{ $list->id }}" @selected(old('id_list_rab', $dayapelanggan?->id_list_rab) == $list->id)
                                    data-uraian="{{ $list->nama_pelanggan }}">
                                    {{ $list->id_pelanggan }} — {{ $list->nama_pelanggan }} (WO {{ $list->no_wo }}, #{{ $list->id }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_list_rab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="uraian">Uraian</label>
                        <input id="uraian" class="form-control" readonly placeholder="Pilih ID Pelanggan">
                    </div>

                    <div class="form-group">
                        <label for="jumlah_plg">Jumlah PLG</label>
                        <input type="number" id="jumlah_plg" name="jumlah_plg" min="1" max="4294967295" required
                            value="{{ old('jumlah_plg', $dayapelanggan?->jumlah_plg ?? 1) }}"
                            class="form-control @error('jumlah_plg') is-invalid @enderror">
                        @error('jumlah_plg')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @foreach (['awal' => 'Awal', 'akhir' => 'Akhir'] as $stage => $label)
                        @php($tarif = 'tarif_'.$stage)
                        @php($daya = 'daya_'.$stage)
                        <div class="form-group">
                            <label for="{{ $tarif }}">Tarif {{ $label }}</label>
                            <select id="{{ $tarif }}" name="{{ $tarif }}" required
                                @class(['form-control', 'is-invalid' => $errors->has($tarif)])>
                                <option value="">Pilih Tarif {{ $label }}</option>
                                @foreach ($dayas->keys() as $name)
                                    <option value="{{ $name }}" @selected(old($tarif, $dayapelanggan?->{$tarif}) === (string) $name)>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error($tarif)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="{{ $daya }}">Daya {{ $label }} (VA)</label>
                            <select id="{{ $daya }}" name="{{ $daya }}" required
                                @class(['form-control', 'is-invalid' => $errors->has($daya)])>
                                <option value="">Pilih Daya {{ $label }}</option>
                                @foreach ($dayas as $name => $options)
                                    @foreach ($options->pluck('daya')->unique() as $value)
                                        <option value="{{ $value }}" data-tarif="{{ $name }}"
                                            @selected(old($tarif, $dayapelanggan?->{$tarif}) === (string) $name && old($daya, $dayapelanggan?->{$daya}) == $value)>
                                            {{ number_format($value, 0, ',', '.') }} VA
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error($daya)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <a href="{{ route('dayapelanggans.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($listrabs->isEmpty() || $dayas->isEmpty())>{{ $dayapelanggan ? 'Simpan Perubahan' : 'Simpan Daya Pelanggan' }}</button>
                </form>
            </x-stisla.card>
        </div>
    </div>
    <script>
        const listRab = document.getElementById('id_list_rab');
        function updateUraian() {
            document.getElementById('uraian').value = listRab.selectedOptions[0]?.dataset.uraian ?? '';
        }
        listRab.addEventListener('change', updateUraian);
        updateUraian();

        for (const stage of ['awal', 'akhir']) {
            const tarif = document.getElementById('tarif_' + stage);
            const daya = document.getElementById('daya_' + stage);
            const [placeholder, ...options] = daya.options;
            function filterDaya() {
                const selected = daya.value;
                const matches = options.filter(option => option.dataset.tarif === tarif.value);
                daya.replaceChildren(placeholder, ...matches);
                daya.value = matches.some(option => option.value === selected) ? selected : '';
                daya.disabled = !tarif.value;
            }
            tarif.addEventListener('change', filterDaya);
            filterDaya();
        }
    </script>
</x-stisla.dashboard.layout>
