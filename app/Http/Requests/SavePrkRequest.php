<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePrkRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_program' => ['bail', 'required', 'integer', 'exists:programs,id'],
            'nama_prk' => ['bail', 'required', 'string', 'max:255'],
            'pagu' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'numeric' => ':Attribute harus berupa angka.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute melebihi batas yang dapat disimpan.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'id_program.integer' => 'Pilihan Program tidak valid.',
            'id_program.exists' => 'Program yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_program' => 'Program',
            'nama_prk' => 'Nama PRK',
            'pagu' => 'Pagu',
        ];
    }
}
