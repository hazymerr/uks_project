<?php

namespace App\Exports;

use App\Exports\Concerns\HasStandardExcelStyles;
use App\Models\Siswa;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    use HasStandardExcelStyles;

    private int $rowNumber = 0;

    public function __construct(
        private readonly array $filters = [],
    ) {
    }

    public function collection(): Enumerable
    {
        return Siswa::query()
            ->filter($this->filters)
            ->orderBy('nama')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Kelas',
            'Jurusan',
            'Jenis Kelamin',
            'No. HP',
        ];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->rowNumber,
            $row->nama,
            $row->kelas,
            $row->jurusan,
            $row->jenis_kelamin,
            $row->no_hp ?: '-',
        ];
    }

    public function title(): string
    {
        return 'Data Siswa';
    }
}
