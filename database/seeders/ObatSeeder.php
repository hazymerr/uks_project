<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => now()->addYears(2)->toDateString(),
            ],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}
