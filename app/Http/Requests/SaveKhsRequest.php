<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveKhsRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_pelaksana' => ['bail', 'required', 'integer', 'exists:pelaksanas,id'],
            'nama_khs' => ['bail', 'required', 'string', 'max:255'],
            'pagu_khs' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
            'total_nilai_kontrak' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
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
            'id_pelaksana.integer' => 'Pilihan Pelaksana tidak valid.',
            'id_pelaksana.exists' => 'Pelaksana yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_pelaksana' => 'Pelaksana',
            'nama_khs' => 'Nama KHS',
            'pagu_khs' => 'Pagu KHS',
            'total_nilai_kontrak' => 'Total Nilai Kontrak',
        ];
    }
}
