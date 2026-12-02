@extends('layouts.app')

@section('title', "Detail Obat — {$obat->nama_obat}")
@section('page-title', 'Detail Data Obat')
@section('page-subtitle', 'Informasi stok serta riwayat pemberian obat')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('obats.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Obat
        </a>

        <a href="{{ route('obats.edit', $obat) }}"
           class="px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold transition-colors">
            Edit Obat
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kartu Informasi Obat --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $obat->nama_obat }}</h2>
                <p class="text-xs font-semibold text-slate-500 mt-0.5">{{ $obat->kategori }}</p>
                @php
                    $statusLabel = match (true) {
                        $obat->jumlah_stok === 0 => ['Habis', 'bg-rose-100 text-rose-700'],
                        $obat->jumlah_stok <= 5 => ['Stok Menipis', 'bg-amber-100 text-amber-800'],
                        default => ['Stok Tersedia', 'bg-emerald-100 text-emerald-700'],
                    };
                @endphp
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold mt-2 {{ $statusLabel[1] }}">
                    {{ $statusLabel[0] }}
                </span>
            </div>

            <dl class="divide-y divide-slate-100 text-sm">
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Sisa Stok</dt>
                    <dd class="font-bold text-slate-900 tabular-nums">{{ number_format($obat->jumlah_stok) }} {{ $obat->satuan }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Tanggal Kadaluarsa</dt>
                    <dd class="font-semibold text-slate-800 tabular-nums">{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->translatedFormat('d M Y') : '-' }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Total Diberikan</dt>
                    <dd class="font-semibold text-teal-700">{{ $obat->kunjungans->count() }} kali kunjungan</dd>
                </div>
            </dl>
        </div>

        {{-- Riwayat Pemberian Obat --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Riwayat Pemberian Obat</h3>
                <p class="text-xs text-slate-500">Daftar siswa yang pernah menerima {{ $obat->nama_obat }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Siswa</th>
                            <th class="px-5 py-3 text-left">Keluhan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($obat->kunjungans as $kunjungan)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-700 tabular-nums">
                                    {{ optional($kunjungan->tanggal_kunjungan)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('siswas.show', $kunjungan->siswa) }}" class="font-semibold text-slate-900 hover:text-teal-700">
                                        {{ $kunjungan->siswa?->nama ?? '-' }}
                                    </a>
                                    <p class="text-xs text-slate-500">{{ $kunjungan->siswa?->kelas }} {{ $kunjungan->siswa?->jurusan }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $kunjungan->keluhan }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('kunjungans.show', $kunjungan) }}"
                                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                    Obat ini belum pernah diberikan pada catatan kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
