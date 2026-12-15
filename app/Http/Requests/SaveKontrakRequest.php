<?php

namespace App\Http\Requests;

use App\Models\Kontrak;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class SaveKontrakRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->input('jenis_kontrak') === 'NON KHS') {
            $this->merge(['id_khs' => null]);
        }
    }

    /** @return array<string, list<string|Exists>> */
    public function rules(): array
    {
        return [
            'id_khs' => ['bail', 'required_if:jenis_kontrak,KHS', 'nullable', 'integer', 'exists:khs,id'],
            'uraian_kontrak' => ['bail', 'required', 'string', 'max:255'],
            'jenis_kontrak' => ['bail', 'required', 'string', 'in:'.implode(',', Kontrak::JENIS_KONTRAK)],
            'id_program' => ['bail', 'nullable', 'integer', 'exists:programs,id'],
            'id_prk' => ['bail', 'nullable', 'integer', Rule::exists('prks', 'id')->where('id_program', $this->integer('id_program'))],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'id_khs.required_if' => 'KHS wajib dipilih untuk jenis kontrak KHS.',
            'id_program.exists' => 'Program tidak ditemukan.',
            'id_prk.exists' => 'PRK tidak tersedia untuk Program yang dipilih.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'jenis_kontrak.in' => 'Pilih jenis kontrak KHS atau NON KHS.',
            'id_khs.integer' => 'Pilihan KHS tidak valid.',
            'id_khs.exists' => 'KHS yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_khs' => 'KHS',
            'uraian_kontrak' => 'Uraian Kontrak',
            'jenis_kontrak' => 'Jenis Kontrak',
            'id_program' => 'Program',
            'id_prk' => 'PRK',
        ];
    }
}
