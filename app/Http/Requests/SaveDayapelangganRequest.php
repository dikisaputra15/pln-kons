<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveDayapelangganRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_pelanggan' => ['bail', 'required', 'string', 'max:255'],
            'tarif_awal' => ['bail', 'required', 'string', 'max:255'],
            'daya_awal' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
            'tarif_akhir' => ['bail', 'required', 'string', 'max:255'],
            'daya_akhir' => ['bail', 'required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'numeric' => ':Attribute harus berupa angka.',
            'min.numeric' => ':Attribute minimal :min VA.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'max.numeric' => ':Attribute melebihi batas yang dapat disimpan.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_pelanggan' => 'ID pelanggan',
            'tarif_awal' => 'tarif awal',
            'daya_awal' => 'daya awal',
            'tarif_akhir' => 'tarif akhir',
            'daya_akhir' => 'daya akhir',
        ];
    }
}
