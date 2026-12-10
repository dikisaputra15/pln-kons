<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class SaveItemRequest extends FormRequest
{
    /** @return array<string, list<string|Exists>> */
    public function rules(): array
    {
        return [
            'uraian_item' => ['nullable', 'string', 'max:255'],
            'id_jenis' => ['bail', 'required', 'integer', 'exists:jenis,id'],
            'id_satuan' => ['bail', 'required', 'integer', 'exists:satuans,id'],
            'id_jenis_pekerjaan' => ['bail', 'required', 'integer', 'exists:jenispekerjaans,id'],
            'id_sub_jenis_pekerjaan' => [
                'bail',
                'required',
                'integer',
                Rule::exists('subjenispekerjaans', 'id')->where('id_jenis_pekerjaan', $this->integer('id_jenis_pekerjaan')),
            ],
            'id_jenis_pengadaan' => ['bail', 'required', 'integer', 'exists:jenispengadaans,id'],
            'id_unit' => ['bail', 'required', 'integer', 'exists:units,id'],
            'id_khs' => ['bail', 'required', 'integer', 'exists:khs,id'],
            'harga_satuan_analisa' => ['bail', 'required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
            'harga_satuan_kontrak' => ['bail', 'required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'uraian_item.string' => 'Uraian Item harus berupa teks.',
            'uraian_item.max' => 'Uraian Item maksimal :max karakter.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
            'id_sub_jenis_pekerjaan.exists' => 'Pilih subjenis yang sesuai dengan Jenis Pekerjaan.',
            'numeric' => ':Attribute harus berupa angka.',
            'decimal' => ':Attribute maksimal memiliki dua angka desimal.',
            'between.numeric' => ':Attribute harus antara 0 dan 999.999,99.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_jenis' => 'Jenis',
            'id_satuan' => 'Satuan',
            'id_jenis_pekerjaan' => 'Jenis Pekerjaan',
            'id_sub_jenis_pekerjaan' => 'Subjenis Pekerjaan',
            'id_jenis_pengadaan' => 'Jenis Pengadaan',
            'id_unit' => 'Unit',
            'id_khs' => 'KHS',
            'harga_satuan_analisa' => 'Harga Satuan Analisa',
            'harga_satuan_kontrak' => 'Harga Satuan Kontrak',
        ];
    }
}
