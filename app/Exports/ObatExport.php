<?php

namespace App\Exports;

use App\Exports\Concerns\HasStandardExcelStyles;
use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class ObatExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    use HasStandardExcelStyles;

    private int $rowNumber = 0;

    public function __construct(
        private readonly array $filters = [],
    ) {
    }

    public function collection(): Enumerable
    {
        return Obat::query()
            ->filter($this->filters)
            ->orderBy('nama_obat')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat / P3K',
            'Kategori',
            'Jumlah Stok',
            'Satuan',
            'Status Stok',
            'Tanggal Kadaluarsa',
        ];
    }

    public function map(mixed $row): array
    {
        $status = match (true) {
            $row->jumlah_stok === 0 => 'Habis',
            $row->jumlah_stok <= 5 => 'Menipis',
            default => 'Tersedia',
        };

        return [
            ++$this->rowNumber,
            $row->nama_obat,
            $row->kategori,
            $row->jumlah_stok,
            $row->satuan,
            $status,
            $row->tanggal_kadaluarsa ? $row->tanggal_kadaluarsa->format('d/m/Y') : '-',
        ];
    }

    public function title(): string
    {
        return 'Data Obat';
    }
}
