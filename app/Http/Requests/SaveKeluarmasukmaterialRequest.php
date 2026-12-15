<?php

namespace App\Http\Requests;

use App\Models\Keluarmasukmaterial;
use App\Models\Kontrakmaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class SaveKeluarmasukmaterialRequest extends FormRequest
{
    /** @return array<string, list<string|In>> */
    public function rules(): array
    {
        return [
            'id_kontrak_material' => ['bail', 'required', 'integer', 'exists:kontrakmaterials,id'],
            'id_list_rab' => ['bail', 'required', 'integer', 'exists:listrabs,id'],
            'volume' => ['bail', 'required', 'numeric', 'between:0,'.PHP_FLOAT_MAX],
            'jenis' => ['required', 'string', Rule::in(array_keys(Keluarmasukmaterial::ARAH_PER_JENIS))],
            'tgl_keluar_masuk' => ['required', 'date_format:Y-m-d'],
        ];
    }

    /** @return array<string, mixed> */
    public function transactionData(): array
    {
        $data = $this->validated();
        $contract = Kontrakmaterial::query()->findOrFail($data['id_kontrak_material']);

        return [
            ...$data,
            'id_satuan' => $contract->stokMaterial->id_satuan,
            'keluar_masuk' => Keluarmasukmaterial::ARAH_PER_JENIS[$data['jenis']],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => 'Pilihan :attribute tidak ditemukan.',
            'numeric' => ':Attribute harus berupa angka.',
            'volume.between' => 'Volume harus berupa angka nonnegatif dalam rentang yang dapat disimpan.',
            'date_format' => ':Attribute harus berupa tanggal yang valid.',
            'in' => 'Pilihan :attribute tidak valid.',
            'string' => ':Attribute harus berupa teks.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_kontrak_material' => 'Kontrak Material',
            'id_list_rab' => 'List RAB',
            'volume' => 'Volume',
            'jenis' => 'Jenis',
            'tgl_keluar_masuk' => 'Tanggal Keluar/Masuk',
        ];
    }
}
