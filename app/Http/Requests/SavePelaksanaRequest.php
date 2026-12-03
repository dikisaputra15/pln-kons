<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePelaksanaRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nama_pelaksana' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pelaksana.required' => 'Nama pelaksana wajib diisi.',
            'nama_pelaksana.string' => 'Nama pelaksana harus berupa teks.',
            'nama_pelaksana.max' => 'Nama pelaksana maksimal :max karakter.',
        ];
    }
}
