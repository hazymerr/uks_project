@extends('layouts.pdf')

@section('title', 'Laporan Data Siswa')
@section('report-title', 'Laporan Data Siswa UKS')
@section('total-count', $siswas->count())

@if (array_filter($filters ?? []))
    @section('filter-summary')
        @php
            $parts = [];
            if (!empty($filters['search'])) $parts[] = 'Pencarian: "' . $filters['search'] . '"';
            if (!empty($filters['kelas'])) $parts[] = 'Kelas: ' . $filters['kelas'];
            if (!empty($filters['jurusan'])) $parts[] = 'Jurusan: ' . $filters['jurusan'];
            if (!empty($filters['jenis_kelamin'])) $parts[] = 'Gender: ' . $filters['jenis_kelamin'];
        @endphp
        {{ implode(' | ', $parts) }}
    @endsection
@endif

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Lengkap</th>
                <th style="width: 90px;">Kelas</th>
                <th style="width: 90px;">Jurusan</th>
                <th style="width: 95px;">Jenis Kelamin</th>
                <th style="width: 110px;">No. HP</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswas as $siswa)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $siswa->nama }}</strong></td>
                    <td>{{ $siswa->kelas }}</td>
                    <td>{{ $siswa->jurusan }}</td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>{{ $siswa->no_hp ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
