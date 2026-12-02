@extends('layouts.pdf')

@section('title', 'Laporan Data Obat')
@section('report-title', 'Laporan Stok Obat & Perlengkapan P3K UKS')
@section('total-count', $obats->count())

@if (array_filter($filters ?? []))
    @section('filter-summary')
        @php
            $parts = [];
            if (!empty($filters['search'])) $parts[] = 'Pencarian: "' . $filters['search'] . '"';
            if (!empty($filters['kategori'])) $parts[] = 'Kategori: ' . $filters['kategori'];
            if (!empty($filters['stok_status'])) $parts[] = 'Status Stok: ' . ucfirst($filters['stok_status']);
        @endphp
        {{ implode(' | ', $parts) }}
    @endsection
@endif

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Obat / Perlengkapan P3K</th>
                <th style="width: 110px;">Kategori</th>
                <th class="text-center" style="width: 55px;">Stok</th>
                <th style="width: 75px;">Satuan</th>
                <th class="text-center" style="width: 80px;">Status</th>
                <th style="width: 100px;">Kadaluarsa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obats as $obat)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $obat->nama_obat }}</strong></td>
                    <td>{{ $obat->kategori }}</td>
                    <td class="text-center">{{ number_format($obat->jumlah_stok) }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td class="text-center">
                        @if ($obat->jumlah_stok === 0)
                            <span class="badge badge-danger">Habis</span>
                        @elseif ($obat->jumlah_stok <= 5)
                            <span class="badge badge-warn">Menipis</span>
                        @else
                            <span class="badge badge-ok">Tersedia</span>
                        @endif
                    </td>
                    <td>{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
