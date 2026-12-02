<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ObatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_obat' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_stok' => ['required', 'integer', 'min:0', 'max:1000000'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_obat' => 'nama obat',
            'kategori' => 'kategori obat',
            'jumlah_stok' => 'jumlah stok',
            'satuan' => 'satuan',
            'tanggal_kadaluarsa' => 'tanggal kadaluarsa',
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_stok.min' => 'Jumlah stok obat tidak boleh bernilai negatif.',
        ];
    }
}
