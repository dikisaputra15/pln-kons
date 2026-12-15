<?php

namespace App\Http\Requests;

use App\Models\Daya;
use App\Models\Listrab;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SaveDayapelangganRequest extends FormRequest
{
    /** @return array<string, list<string|Closure>> */
    public function rules(): array
    {
        $rules = ['id_list_rab' => ['bail', 'required', 'integer', 'exists:listrabs,id']];

        foreach (['awal', 'akhir'] as $stage) {
            $rules['tarif_'.$stage] = ['bail', 'required', 'string', 'max:255', 'exists:tarifs,nama_tarif'];
            $rules['daya_'.$stage] = [
                'bail', 'required', 'integer', 'min:1',
                function (string $attribute, mixed $value, Closure $fail) use ($stage): void {
                    $tarif = $this->input('tarif_'.$stage);
                    if (! is_string($tarif) || ! Daya::query()->where('daya', $value)->whereRelation('tarif', 'nama_tarif', $tarif)->exists()) {
                        $fail('Daya tidak tersedia untuk tarif yang dipilih.');
                    }
                },
            ];
        }

        return $rules;
    }

    /** @return array<string, mixed> */
    public function customerData(): array
    {
        $data = $this->validated();
        $data['id_pelanggan'] = Listrab::query()->findOrFail($data['id_list_rab'])->id_pelanggan;

        return $data;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => 'Pilihan :attribute tidak ditemukan.',
            'min.numeric' => ':Attribute minimal :min VA.',
            'max.string' => ':Attribute maksimal :max karakter.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_list_rab' => 'ID pelanggan',
            'tarif_awal' => 'tarif awal',
            'daya_awal' => 'daya awal',
            'tarif_akhir' => 'tarif akhir',
            'daya_akhir' => 'daya akhir',
        ];
    }
}
