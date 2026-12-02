<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:30'],
            'jurusan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]*$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama lengkap siswa',
            'kelas' => 'kelas',
            'jurusan' => 'jurusan',
            'jenis_kelamin' => 'jenis kelamin',
            'no_hp' => 'nomor HP',
        ];
    }

    public function messages(): array
    {
        return [
            'no_hp.regex' => 'Format nomor HP hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
        ];
    }
}
