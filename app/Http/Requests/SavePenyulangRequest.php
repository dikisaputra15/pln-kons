<?php

namespace App\Http\Requests;

use App\Models\Penyulang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class SavePenyulangRequest extends FormRequest
{
    /** @return array<string, list<string|Exists>> */
    public function rules(): array
    {
        // DECIMAL(8,2) can store up to 999999.99 MVA.
        $maxAmpere = floor(999999.99 * 1000 / (20 * sqrt(3)) * 100) / 100;
        $ampere = ['bail', 'required', 'numeric', 'min:0', 'max:'.$maxAmpere];

        return [
            'id_gi' => ['bail', 'required', 'integer', 'exists:gis,id'],
            'id_trafo_gi' => [
                'bail', 'required', 'integer',
                Rule::exists('trafogis', 'id')->where('id_gi', $this->integer('id_gi')),
            ],
            'nama_penyulang' => ['required', 'string', 'max:255'],
            'jenis_penyulang' => ['bail', 'required', 'string', 'in:'.implode(',', Penyulang::JENIS_PENYULANG)],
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
            'id_trafo_gi.integer' => 'Pilihan Trafo GI tidak valid.',
            'id_trafo_gi.exists' => 'Trafo tidak tersedia untuk GI yang dipilih.',
            'jenis_penyulang.in' => 'Pilih jenis penyulang yang tersedia.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_gi' => 'Nama GI',
            'id_trafo_gi' => 'Trafo GI',
            'nama_penyulang' => 'Nama Penyulang',
            'jenis_penyulang' => 'Jenis Penyulang',
            'kapasitas_ampere' => 'Kapasitas (A)',
            'beban_tertinggi_ampere' => 'Beban Tertinggi (A)',
            'beban_rata_ampere' => 'Beban Rata-rata (A)',
        ];
    }
}
