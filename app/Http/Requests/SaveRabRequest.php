<?php

namespace App\Http\Requests;

use App\Models\Rab;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SaveRabRequest extends FormRequest
{
    /** @return array<string, list<string|Closure>> */
    public function rules(): array
    {
        $finiteNumber = static function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_finite((float) $value)) {
                $fail(':Attribute berada di luar rentang angka yang dapat disimpan.');
            }
        };

        return [
            'id_list_rab' => ['bail', 'required', 'integer', 'exists:listrabs,id'],
            'id_item' => ['bail', 'required', 'integer', 'exists:items,id'],
            'id_prk' => ['bail', 'required', 'integer', 'exists:prks,id'],
            'id_kontrak' => ['bail', 'required', 'integer', 'exists:kontraks,id'],
            ...array_fill_keys(Rab::AMOUNT_FIELDS, ['bail', 'required', 'numeric', $finiteNumber]),
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
            'numeric' => ':Attribute harus berupa angka.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_list_rab' => 'List RAB',
            'id_item' => 'Item',
            'id_prk' => 'PRK',
            'id_kontrak' => 'Kontrak',
        ];
    }
}
