@extends('layouts.app')

@section('title', "Detail Siswa — {$siswa->nama}")
@section('page-title', 'Detail Data Siswa')
@section('page-subtitle', 'Informasi lengkap profil siswa dan riwayat kunjungan ke UKS')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('siswas.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Siswa
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('kunjungans.create', ['siswa_id' => $siswa->id]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm transition-colors">
                + Catat Kunjungan Siswa Ini
            </a>
            <a href="{{ route('siswas.edit', $siswa) }}"
               class="px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold transition-colors">
                Edit Siswa
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kartu Profil Siswa --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center text-xl font-extrabold shrink-0">
                    {{ strtoupper(mb_substr($siswa->nama, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900 truncate">{{ $siswa->nama }}</h2>
                    <p class="text-sm text-slate-500">{{ $siswa->kelas }} &bull; {{ $siswa->jurusan }}</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100 text-sm">
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="font-semibold text-slate-800">{{ $siswa->jenis_kelamin }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Kelas</dt>
                    <dd class="font-semibold text-slate-800">{{ $siswa->kelas }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Jurusan</dt>
                    <dd class="font-semibold text-slate-800">{{ $siswa->jurusan }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">No. HP</dt>
                    <dd class="font-semibold text-slate-800 tabular-nums">{{ $siswa->no_hp ?: '-' }}</dd>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <dt class="text-slate-500">Total Kunjungan</dt>
                    <dd class="font-bold text-teal-700">{{ $siswa->kunjungans->count() }} kali</dd>
                </div>
            </dl>
        </div>

        {{-- Riwayat Kunjungan Siswa --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Riwayat Kunjungan ke UKS</h3>
                <p class="text-xs text-slate-500">Daftar keluhan dan obat yang pernah diberikan kepada {{ $siswa->nama }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Keluhan</th>
                            <th class="px-5 py-3 text-left">Obat Diberikan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($siswa->kunjungans as $kunjungan)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-700 tabular-nums">
                                    {{ optional($kunjungan->tanggal_kunjungan)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    <p class="font-medium">{{ $kunjungan->keluhan }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Jumlah: {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan }}</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-xs font-semibold">
                                        {{ $kunjungan->obat?->nama_obat ?? '-' }}
                                    </span>
                                </td>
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
                                    Siswa ini belum memiliki riwayat kunjungan ke UKS.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
