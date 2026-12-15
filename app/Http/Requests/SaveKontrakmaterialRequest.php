<?php

namespace App\Http\Requests;

use App\Models\Stokmaterial;
use Illuminate\Foundation\Http\FormRequest;

class SaveKontrakmaterialRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'id_material' => ['bail', 'required', 'integer', 'exists:stokmaterials,id'],
            'id_pelaksana' => ['bail', 'required', 'integer', 'exists:pelaksanas,id'],
            'volume' => ['bail', 'required', 'numeric', 'between:0,'.PHP_FLOAT_MAX],
            'tgl_aktif' => ['required', 'date_format:Y-m-d'],
            'tgl_berakhir' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:tgl_aktif'],
        ];
    }

    /** @return array<string, mixed> */
    public function contractData(): array
    {
        $data = $this->validated();
        $data['id_satuan'] = Stokmaterial::query()->findOrFail($data['id_material'])->id_satuan;

        return $data;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'exists' => 'Pilihan :attribute tidak ditemukan.',
            'numeric' => ':Attribute harus berupa angka.',
            'volume.between' => 'Volume harus berupa angka nonnegatif dalam rentang yang dapat disimpan.',
            'date_format' => ':Attribute harus berupa tanggal yang valid.',
            'tgl_berakhir.after_or_equal' => 'Tanggal Berakhir harus sama dengan atau setelah Tanggal Aktif.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'id_material' => 'Material',
            'id_pelaksana' => 'Penyedia',
            'volume' => 'Volume',
            'tgl_aktif' => 'Tanggal Aktif',
            'tgl_berakhir' => 'Tanggal Berakhir',
        ];
    }
}
