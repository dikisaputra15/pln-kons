<?php

namespace App\Http\Requests;

use App\Models\Kontrak;
use Illuminate\Foundation\Http\FormRequest;

class SaveKontrakRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_khs' => ['bail', 'required', 'integer', 'exists:khs,id'],
            'uraian_kontrak' => ['bail', 'required', 'string', 'max:255'],
            'jenis_kontrak' => ['bail', 'required', 'string', 'in:'.implode(',', Kontrak::JENIS_KONTRAK)],
            'nilai_kontrak' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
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
            'nilai_kontrak' => 'Nilai Kontrak',
        ];
    }
}
