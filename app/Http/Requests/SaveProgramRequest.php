<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveProgramRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_unit' => ['bail', 'required', 'integer', 'exists:units,id'],
            'nama_program' => ['bail', 'required', 'string', 'max:255'],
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
            'id_unit.integer' => 'Pilihan Unit tidak valid.',
            'id_unit.exists' => 'Unit yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_unit' => 'Unit',
            'nama_program' => 'Nama Program',
            'pagu' => 'Pagu',
        ];
    }
}
