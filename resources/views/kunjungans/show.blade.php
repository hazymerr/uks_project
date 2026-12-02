@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('page-title', 'Detail Kunjungan UKS')
@section('page-subtitle', 'Informasi lengkap pelayanan kesehatan siswa di Unit Kesehatan Sekolah')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('kunjungans.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Kunjungan
        </a>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('kunjungans.edit', $kunjungan) }}"
               class="px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold transition-colors">
                Edit Kunjungan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detail Keluhan & Tindakan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal Kunjungan</p>
                    <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">
                        {{ optional($kunjungan->tanggal_kunjungan)->translatedFormat('l, d F Y') }}
                    </h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-bold">
                    Tercatat di UKS
                </span>
            </div>

            <div class="space-y-4">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Keluhan Siswa</h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-800 leading-relaxed">
                        {{ $kunjungan->keluhan }}
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Jumlah Obat Diberikan</h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-sm font-semibold text-slate-800">
                        {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan ?? 'unit' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Siswa & Obat --}}
        <div class="space-y-6">
            {{-- Info Siswa --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Data Siswa</h3>
                @if ($kunjungan->siswa)
                    <div>
                        <a href="{{ route('siswas.show', $kunjungan->siswa) }}"
                           class="text-base font-bold text-slate-900 hover:text-teal-700 transition-colors">
                            {{ $kunjungan->siswa->nama }}
                        </a>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $kunjungan->siswa->kelas }} &bull; {{ $kunjungan->siswa->jurusan }}</p>
                    </div>
                    <div class="pt-2 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                        <p><strong>Jenis Kelamin:</strong> {{ $kunjungan->siswa->jenis_kelamin }}</p>
                        <p><strong>No. HP:</strong> {{ $kunjungan->siswa->no_hp ?: '-' }}</p>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Data siswa tidak tersedia.</p>
                @endif
            </div>

            {{-- Info Obat --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Obat Diberikan</h3>
                @if ($kunjungan->obat)
                    <div class="min-w-0">
                        <a href="{{ route('obats.show', $kunjungan->obat) }}"
                           class="text-base font-bold text-slate-900 hover:text-teal-700 truncate block">
                            {{ $kunjungan->obat->nama_obat }}
                        </a>
                        <p class="text-xs text-slate-500 mt-1">
                            Kategori: <strong class="text-slate-700">{{ $kunjungan->obat->kategori }}</strong>
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Sisa stok saat ini: <strong class="text-slate-700">{{ $kunjungan->obat->jumlah_stok }} {{ $kunjungan->obat->satuan }}</strong>
                        </p>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Data obat tidak tersedia.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
