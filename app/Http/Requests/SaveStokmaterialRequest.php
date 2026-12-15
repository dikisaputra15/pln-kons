<?php

namespace App\Http\Requests;

use App\Models\Item;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SaveStokmaterialRequest extends FormRequest
{
    /** @return array<string, list<string|Closure>> */
    public function rules(): array
    {
        $optionalText = ['nullable', 'string', 'max:255'];

        return [
            'id_satuan' => ['bail', 'required', 'integer', 'exists:satuans,id'],
            'nama_material' => [
                'bail', 'required', 'string', 'max:255',
                function (string $attribute, string $value, Closure $fail): void {
                    if (! Item::materialItems()->where('uraian_item', $value)->exists()) {
                        $fail('Pilih Nama Material dari Item berjenis Material.');
                    }
                },
            ],
            'stok_sap' => $optionalText,
            'stok_fisik' => $optionalText,
            'kebutuhan_jangka_panjang' => $optionalText,
            'kebutuhan_jangka_pendek' => $optionalText,
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'id_satuan.integer' => 'Pilihan Satuan tidak valid.',
            'id_satuan.exists' => 'Satuan yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_satuan' => 'Satuan',
            'nama_material' => 'Nama Material',
            'stok_sap' => 'Stok SAP',
            'stok_fisik' => 'Stok Fisik',
            'kebutuhan_jangka_panjang' => 'Kebutuhan Jangka Panjang',
            'kebutuhan_jangka_pendek' => 'Kebutuhan Jangka Pendek',
        ];
    }
}
