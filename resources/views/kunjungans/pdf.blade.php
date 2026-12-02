@extends('layouts.pdf')

@section('title', 'Laporan Riwayat Kunjungan')
@section('report-title', 'Laporan Riwayat Kunjungan Siswa UKS')
@section('total-count', $kunjungans->count())

@if (array_filter($filters ?? []))
    @section('filter-summary')
        @php
            $parts = [];
            if (!empty($filters['search'])) $parts[] = 'Siswa: "' . $filters['search'] . '"';
            if (!empty($filters['obat_id'])) $parts[] = 'Obat: ' . ($filteredObatNama ?? $filters['obat_id']);
        @endphp
        {{ implode(' | ', $parts) }}
    @endsection
@endif

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                <th style="width: 78px;">Tanggal</th>
                <th>Nama Siswa</th>
                <th style="width: 90px;">Kelas / Jurusan</th>
                <th>Keluhan</th>
                <th style="width: 120px;">Obat Diberikan</th>
                <th class="text-center" style="width: 75px;">Jumlah Obat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ optional($kunjungan->tanggal_kunjungan)->format('d/m/Y') ?? '-' }}</td>
                    <td><strong>{{ $kunjungan->siswa?->nama ?? '-' }}</strong></td>
                    <td>{{ trim(($kunjungan->siswa?->kelas ?? '') . ' ' . ($kunjungan->siswa?->jurusan ?? '')) ?: '-' }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>{{ $kunjungan->obat?->nama_obat ?? '-' }}</td>
                    <td class="text-center">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
