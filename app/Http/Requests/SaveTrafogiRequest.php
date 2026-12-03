<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveTrafogiRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        // DECIMAL(8,2) can store up to 999999.99 MVA.
        $maxAmpere = floor(999999.99 * 1000 / (20 * sqrt(3)) * 100) / 100;
        $ampere = ['bail', 'required', 'numeric', 'min:0', 'max:'.$maxAmpere];

        return [
            'id_gi' => ['bail', 'required', 'integer', 'exists:gis,id'],
            'nama_trafo_gi' => ['required', 'string', 'max:255'],
            'kapasitas_ampere' => $ampere,
            'beban_tertinggi_ampere' => $ampere,
            'beban_rata_ampere' => $ampere,
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'numeric' => ':Attribute harus berupa angka.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute maksimal :max.',
            'id_gi.integer' => 'Pilihan GI tidak valid.',
            'id_gi.exists' => 'GI yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_gi' => 'GI',
            'nama_trafo_gi' => 'Nama Trafo GI',
            'kapasitas_ampere' => 'Kapasitas (A)',
            'beban_tertinggi_ampere' => 'Beban Tertinggi (A)',
            'beban_rata_ampere' => 'Beban Rata-rata (A)',
        ];
    }
}
