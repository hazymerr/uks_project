@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard UKS')
@section('page-subtitle', 'Ringkasan data siswa, stok obat, dan kunjungan UKS')

@section('content')
    {{-- Kartu Statistik Sederhana --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Total Siswa</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format($totalSiswa) }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Jenis Obat</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format($totalObat) }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Total Kunjungan</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format($totalKunjungan) }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Kunjungan Hari Ini</p>
            <p class="mt-1 text-2xl font-bold text-teal-700">{{ number_format($kunjunganHariIni) }}</p>
        </div>
    </div>

    {{-- Tombol Aksi Cepat --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('kunjungans.create') }}"
           class="px-3.5 py-2 rounded-md bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
            + Catat Kunjungan
        </a>
        <a href="{{ route('siswas.create') }}"
           class="px-3.5 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium">
            + Tambah Siswa
        </a>
        <a href="{{ route('obats.create') }}"
           class="px-3.5 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium">
            + Tambah Obat
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Kunjungan Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900">Kunjungan Terbaru</h2>
                <a href="{{ route('kunjungans.index') }}" class="text-xs font-medium text-teal-700 hover:underline">
                    Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Siswa</th>
                            <th class="px-4 py-2.5 text-left">Keluhan</th>
                            <th class="px-4 py-2.5 text-left">Obat</th>
                            <th class="px-4 py-2.5 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($kunjunganTerbaru as $kunjungan)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-gray-900">{{ $kunjungan->siswa?->nama ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $kunjungan->siswa?->kelas }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $kunjungan->keluhan }}</td>
                                <td class="px-4 py-2.5 text-gray-700">
                                    {{ $kunjungan->obat?->nama_obat ?? '-' }} ({{ $kunjungan->jumlah_obat }})
                                </td>
                                <td class="px-4 py-2.5 text-xs text-gray-500 whitespace-nowrap">
                                    {{ optional($kunjungan->tanggal_kunjungan)->translatedFormat('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Stok Obat Menipis --}}
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900">Stok Obat &le; 5</h2>
                <a href="{{ route('obats.index') }}" class="text-xs font-medium text-teal-700 hover:underline">
                    Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse ($obatStokMenipis as $obat)
                    <div class="px-4 py-2.5 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-gray-900">{{ $obat->nama_obat }}</div>
                            <div class="text-xs text-gray-500">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</div>
                        </div>
                        <a href="{{ route('obats.edit', $obat) }}" class="text-xs font-medium text-teal-700 hover:underline">
                            Restok
                        </a>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-xs text-gray-500">
                        Semua stok obat aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
