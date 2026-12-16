<?php

namespace App\Http\Requests;

use App\Models\Listrab;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveListrabRequest extends FormRequest
{
    public function rules(): array
    {
        $text = ['required', 'string', 'max:255'];
        $date = ['required', 'date_format:Y-m-d'];
        $number = ['required', 'numeric'];

        return [
            'id_unit' => ['bail', 'required', 'integer', 'exists:units,id'],
            'id_kontrak' => ['bail', 'required', 'integer', 'exists:kontraks,id'],
            'id_khs' => ['bail', 'required', 'integer', 'exists:khs,id'],
            'id_program' => ['bail', 'required', 'integer', 'exists:programs,id'],
            'id_penyulang' => ['bail', 'required', 'integer', 'exists:penyulangs,id'],
            'id_pelanggan' => $text,
            'id_wo' => $text,
            'nama_pelanggan' => $text,
            'alamat' => ['required', 'string', 'max:16000'],
            'jumlah' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'delta_daya' => $number,
            ...array_fill_keys(array_keys(Listrab::COST_FIELDS), ['sometimes', 'required', 'decimal:0,2', 'between:0,9999999999999.99']),
            'nomor_pic' => $text,
            'peruntukan' => $text,
            'tgl_permohonan' => $date,
            'tgl_nodin_sar' => $date,
            'tgl_survey' => $date,
            'tgl_reksis' => $date,
            'tgl_wo' => $date,
            'tgl_penyalaan' => $date,
            'no_nodin_sar' => $text,
            'no_wo' => $text,
            'no_kontrak' => $text,
            'npv' => $number,
            'irr' => $number,
            'pbp' => $number,
            'bcr' => $number,
            ...array_map(fn (array $options): array => ['required', 'string', Rule::in($options)], Listrab::OPTIONS),
            ...array_fill_keys(Listrab::PDF_FIELDS, ['nullable', 'file', 'mimes:pdf', 'max:10240']),
        ];
    }
}
