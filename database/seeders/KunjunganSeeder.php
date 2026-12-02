<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswas = Siswa::orderBy('id')->get()->keyBy('nis');
        $obats = Obat::orderBy('id')->get()->keyBy('nama_obat');

        if ($siswas->isEmpty() || $obats->isEmpty()) {
            return;
        }

        $today = Carbon::today();

        $records = [
            [
                'nis' => '20261001',
                'obat' => 'Paracetamol 500 mg',
                'days_ago' => 0,
                'keluhan' => 'Pusing dan demam ringan setelah jam pelajaran kedua.',
                'keterangan' => 'Siswa beristirahat 30 menit di ruang UKS, suhu tubuh 37.6 C.',
            ],
            [
                'nis' => '20261002',
                'obat' => 'Betadine Solution 30 ml',
                'days_ago' => 0,
                'keluhan' => 'Luka lecet di lutut kanan karena terjatuh saat jam olahraga.',
                'keterangan' => 'Luka dibersihkan dan ditutup kasa bersih.',
            ],
            [
                'nis' => '20261003',
                'obat' => 'Antasida DOEN',
                'days_ago' => 1,
                'keluhan' => 'Nyeri ulu hati dan mual karena belum sarapan pagi.',
                'keterangan' => 'Dianjurkan makan makanan ringan setelah 20 menit.',
            ],
            [
                'nis' => '20261004',
                'obat' => 'Minyak Kayu Putih 60 ml',
                'days_ago' => 1,
                'keluhan' => 'Pusing, badan terasa dingin, dan lemas saat upacara bendera.',
                'keterangan' => 'Diberikan air putih hangat dan istirahat hingga pulih.',
            ],
            [
                'nis' => '20261005',
                'obat' => 'Plester Luka Hansaplast',
                'days_ago' => 2,
                'keluhan' => 'Jari telunjuk tergores penggaris besi saat praktik desain.',
                'keterangan' => 'Luka kecil sudah dibersihkan dan ditutup plester.',
            ],
            [
                'nis' => '20261001',
                'obat' => 'Vitamin C 500 mg',
                'days_ago' => 3,
                'keluhan' => 'Lelah dan kurang fokus setelah kegiatan ekstrakurikuler.',
                'keterangan' => 'Kondisi membaik setelah beristirahat 20 menit.',
            ],
            [
                'nis' => '20261006',
                'obat' => 'Oralit Sachet',
                'days_ago' => 4,
                'keluhan' => 'Perut mulas dan dehidrasi ringan.',
                'keterangan' => 'Diberikan 1 sachet dilarutkan dalam 200 ml air matang.',
            ],
            [
                'nis' => '20261007',
                'obat' => 'Paracetamol 500 mg',
                'days_ago' => 5,
                'keluhan' => 'Sakit kepala tegang menjelang ujian praktik.',
                'keterangan' => 'Dosis 1 tablet sesudah makan, kondisi stabil.',
            ],
            [
                'nis' => '20261008',
                'obat' => 'Rivanol 100 ml',
                'days_ago' => 6,
                'keluhan' => 'Luka gores ringan pada pergelangan tangan kiri.',
                'keterangan' => 'Dikompres menggunakan Rivanol selama 10 menit.',
            ],
            [
                'nis' => '20261009',
                'obat' => 'Antasida DOEN',
                'days_ago' => 7,
                'keluhan' => 'Asam lambung naik dan mual di jam istirahat siang.',
                'keterangan' => 'Siswa kembali ke kelas setelah keluhan mereda.',
            ],
            [
                'nis' => '20261010',
                'obat' => 'Salep Luka Bakar Bioplacenton',
                'days_ago' => 9,
                'keluhan' => 'Kulit lengan terkena uap panas saat praktik bengkel jaringan.',
                'keterangan' => 'Area didinginkan dengan air mengalir lalu dioles salep tipis.',
            ],
            [
                'nis' => '20261011',
                'obat' => 'Kasa Steril 16x16 cm',
                'days_ago' => 11,
                'keluhan' => 'Luka lecet di siku akibat terpeleset di koridor sekolah.',
                'keterangan' => 'Dibersihkan dan dibalut kasa steril dengan baik.',
            ],
        ];

        foreach ($records as $record) {
            $siswa = $siswas->get($record['nis']);
            $obat = $obats->get($record['obat']);

            if (!$siswa || !$obat) {
                continue;
            }

            Kunjungan::create([
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'tanggal_kunjungan' => $today->copy()->subDays($record['days_ago'])->toDateString(),
                'keluhan' => $record['keluhan'],
                'keterangan' => $record['keterangan'],
            ]);
        }
    }
}
