<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'obat_id' => ['required', 'integer', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:2000'],
            'jumlah_obat' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'siswa_id' => 'siswa',
            'obat_id' => 'obat yang diberikan',
            'tanggal_kunjungan' => 'tanggal kunjungan',
            'keluhan' => 'keluhan siswa',
            'jumlah_obat' => 'jumlah obat',
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.exists' => 'Data siswa yang dipilih tidak valid atau tidak ditemukan.',
            'obat_id.exists' => 'Data obat yang dipilih tidak valid atau tidak ditemukan.',
            'jumlah_obat.min' => 'Jumlah obat yang diberikan minimal 1.',
        ];
    }
}
