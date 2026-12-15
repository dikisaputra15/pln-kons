@props(['uids', 'units', 'record'])

<div class="form-group">
    <label for="id_unit_induk">UID</label>
    <select id="id_unit_induk" name="id_unit_induk"
        @class(['form-control', 'is-invalid' => $errors->has('id_unit_induk')])
        @error('id_unit_induk') aria-invalid="true" aria-describedby="id_unit_induk-error" @enderror
        required>
        <option value="">Pilih UID</option>
        @foreach ($uids as $uid)
            <option value="{{ $uid->id }}" @selected(old('id_unit_induk', $record?->id_unit_induk) == $uid->id)>
                {{ $uid->kode_unit_induk }} — {{ $uid->nama_unit_induk }}
            </option>
        @endforeach
    </select>
    @error('id_unit_induk')
        <div id="id_unit_induk-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="id_unit">Unit (opsional)</label>
    <select id="id_unit" name="id_unit"
        @class(['form-control', 'is-invalid' => $errors->has('id_unit')])
        @error('id_unit') aria-invalid="true" aria-describedby="id_unit-error" @enderror>
        <option value="">Tanpa Unit (tingkat UID)</option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}" data-induk="{{ $unit->id_unit_induk }}" @selected(old('id_unit', $record?->id_unit) == $unit->id)>
                {{ $unit->kode_unit }} — {{ $unit->nama_unit }}
            </option>
        @endforeach
    </select>
    @error('id_unit')
        <div id="id_unit-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
    const parentSelect = document.getElementById('id_unit_induk');
    const unitSelect = document.getElementById('id_unit');
    const [placeholder, ...units] = unitSelect.options;

    function filterUnits() {
        const selectedUnit = unitSelect.value;
        const matches = units.filter(option => option.dataset.induk === parentSelect.value);
        unitSelect.replaceChildren(placeholder, ...matches);
        unitSelect.value = matches.some(option => option.value === selectedUnit) ? selectedUnit : '';
        unitSelect.disabled = !parentSelect.value;
        placeholder.textContent = parentSelect.value ? 'Tanpa Unit (tingkat UID)' : 'Pilih UID terlebih dahulu';
    }

    parentSelect.addEventListener('change', filterUnits);
    filterUnits();
</script>
