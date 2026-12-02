<?php

namespace App\Exports;

use App\Exports\Concerns\HasStandardExcelStyles;
use App\Models\Kunjungan;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    use HasStandardExcelStyles;

    private int $rowNumber = 0;

    public function __construct(
        private readonly array $filters = [],
    ) {
    }

    public function collection(): Enumerable
    {
        return Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->filter($this->filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Kunjungan',
            'Nama Siswa',
            'Kelas / Jurusan',
            'Keluhan',
            'Obat Diberikan',
            'Jumlah Obat',
        ];
    }

    public function map(mixed $row): array
    {
        $kelasJurusan = trim(($row->siswa?->kelas ?? '') . ' ' . ($row->siswa?->jurusan ?? ''));

        return [
            ++$this->rowNumber,
            optional($row->tanggal_kunjungan)->format('d/m/Y') ?? '-',
            $row->siswa?->nama ?? '-',
            $kelasJurusan !== '' ? $kelasJurusan : '-',
            $row->keluhan,
            $row->obat?->nama_obat ?? '-',
            $row->jumlah_obat . ($row->obat?->satuan ? ' ' . $row->obat->satuan : ''),
        ];
    }

    public function title(): string
    {
        return 'Riwayat Kunjungan';
    }
}
