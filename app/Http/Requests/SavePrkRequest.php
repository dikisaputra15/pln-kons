<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class SavePrkRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing(['id_unit' => null]);
    }

    /** @return array<string, list<string|Exists>> */
    public function rules(): array
    {
        return [
            'id_program' => ['bail', 'required', 'integer', 'exists:programs,id'],
            'nama_prk' => ['bail', 'required', 'string', 'max:255'],
            'id_unit_induk' => ['bail', 'required', 'integer', 'exists:uids,id'],
            'id_unit' => ['bail', 'nullable', 'integer', Rule::exists('units', 'id')->where('id_unit_induk', $this->integer('id_unit_induk'))],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'id_unit_induk.exists' => 'UID tidak ditemukan.',
            'id_unit.exists' => 'Unit tidak tersedia untuk UID yang dipilih.',
            'integer' => 'Pilihan :attribute tidak valid.',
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
            'id_unit_induk' => 'UID',
            'id_unit' => 'Unit',
        ];
    }
}
