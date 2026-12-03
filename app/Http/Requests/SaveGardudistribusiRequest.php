<?php

namespace App\Http\Requests;

use App\Models\Gardudistribusi;
use Illuminate\Foundation\Http\FormRequest;

class SaveGardudistribusiRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        // Keep the converted value within DECIMAL(8,2).
        $maxKva = floor(999999.99 * sqrt(3) * Gardudistribusi::VOLTAGE / 1000 * 100) / 100;
        $convertible = ['bail', 'required', 'numeric', 'min:0', 'max:'.$maxKva];
        $phbtr = ['bail', 'required', 'numeric', 'min:0', 'max:'.PHP_FLOAT_MAX];

        return [
            'id_penyulang' => ['bail', 'required', 'integer', 'exists:penyulangs,id'],
            'nama_gardu' => ['required', 'string', 'max:255'],
            'jenis' => ['bail', 'required', 'string', 'in:'.implode(',', Gardudistribusi::JENIS_GARDU)],
            'kapasitas_kva' => $convertible,
            'beban_terakhir' => $convertible,
            'kapasitas_phbtr' => $phbtr,
            'phbtr_terpakai' => $phbtr,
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
            'id_penyulang.integer' => 'Pilihan Penyulang tidak valid.',
            'jenis.in' => 'Pilih jenis gardu yang tersedia.',
            'id_penyulang.exists' => 'Penyulang yang dipilih tidak ditemukan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_penyulang' => 'Penyulang',
            'nama_gardu' => 'Nama Gardu',
            'jenis' => 'Jenis Gardu',
            'kapasitas_kva' => 'Kapasitas (kVA)',
            'beban_terakhir' => 'Beban Terakhir (kVA)',
            'kapasitas_phbtr' => 'Kapasitas PHBTR',
            'phbtr_terpakai' => 'PHBTR Terpakai',
        ];
    }
}
