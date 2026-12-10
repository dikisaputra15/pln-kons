<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveTemplateRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_list_template' => ['bail', 'required', 'integer', 'exists:listtemplates,id'],
            'id_item' => ['bail', 'required', 'integer', 'exists:items,id'],
            'koefisien' => ['bail', 'required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
            'harga_satuan_item' => ['bail', 'required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
            'numeric' => ':Attribute harus berupa angka.',
            'decimal' => ':Attribute maksimal memiliki dua angka desimal.',
            'between.numeric' => ':Attribute harus antara 0 dan 999.999,99.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_list_template' => 'List Template',
            'id_item' => 'Item',
            'koefisien' => 'Koefisien',
            'harga_satuan_item' => 'Harga Satuan Item',
        ];
    }
}
