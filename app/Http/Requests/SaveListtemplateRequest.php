<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveListtemplateRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_kategori' => ['bail', 'required', 'integer', 'exists:kategoris,id'],
            'id_satuan' => ['bail', 'required', 'integer', 'exists:satuans,id'],
            'uraian_template' => ['required', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_kategori' => 'Kategori',
            'id_satuan' => 'Satuan',
            'uraian_template' => 'Uraian template',
        ];
    }
}
