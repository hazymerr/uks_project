@extends('layouts.app')

@section('title', 'Data Obat & P3K')
@section('page-title', 'Data Obat & Perlengkapan P3K')
@section('page-subtitle', 'Kelola stok obat dan perlengkapan P3K di Unit Kesehatan Sekolah')

@section('content')
    {{-- Filter & Aksi Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Obat &amp; P3K</h2>
                <p class="text-xs text-slate-500">Total {{ number_format($obats->total()) }} item obat ditemukan</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('obats.export.pdf', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs sm:text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Export PDF
                </a>

                <a href="{{ route('obats.export.excel', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs sm:text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                    Export Excel
                </a>

                <a href="{{ route('obats.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs sm:text-sm font-semibold shadow-sm shadow-teal-600/20 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Obat
                </a>
            </div>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('obats.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-slate-100">
            <div class="sm:col-span-6">
                <label for="search" class="sr-only">Cari nama obat</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Cari nama obat atau perlengkapan P3K..."
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="stok_status" class="sr-only">Filter Status Stok</label>
                <select id="stok_status"
                        name="stok_status"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
                    <option value="">Semua Status Stok</option>
                    <option value="tersedia" @selected(($filters['stok_status'] ?? '') === 'tersedia')>Tersedia (&gt; 5)</option>
                    <option value="menipis" @selected(($filters['stok_status'] ?? '') === 'menipis')>Menipis (1 - 5)</option>
                    <option value="habis" @selected(($filters['stok_status'] ?? '') === 'habis')>Habis (0)</option>
                </select>
            </div>

            <div class="sm:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                    Cari &amp; Filter
                </button>
                @if (array_filter($filters))
                    <a href="{{ route('obats.index') }}"
                       class="px-3 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 text-sm font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Obat --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/80 text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 text-left w-12">No</th>
                        <th class="px-5 py-3.5 text-left">Nama Obat / P3K</th>
                        <th class="px-5 py-3.5 text-left">Kategori</th>
                        <th class="px-5 py-3.5 text-center">Stok</th>
                        <th class="px-5 py-3.5 text-left">Satuan</th>
                        <th class="px-5 py-3.5 text-left">Kadaluarsa</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($obats as $obat)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-5 py-3.5 text-slate-500 tabular-nums">{{ $obats->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('obats.show', $obat) }}" class="font-bold text-slate-900 hover:text-teal-700 transition-colors">
                                    {{ $obat->nama_obat }}
                                </a>
                                <p class="text-xs text-slate-400 mt-0.5">Digunakan {{ $obat->kunjungans_count }} kali</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                    {{ $obat->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                @php
                                    $badgeClass = match (true) {
                                        $obat->jumlah_stok === 0 => 'bg-rose-100 text-rose-700',
                                        $obat->jumlah_stok <= 5 => 'bg-amber-100 text-amber-800',
                                        default => 'bg-emerald-100 text-emerald-700',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold tabular-nums {{ $badgeClass }}">
                                    {{ number_format($obat->jumlah_stok) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-700">{{ $obat->satuan }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-medium text-slate-600 tabular-nums">
                                {{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('obats.show', $obat) }}"
                                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 transition-colors">
                                        Detail
                                    </a>
                                    <a href="{{ route('obats.edit', $obat) }}"
                                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition-colors">
                                        Edit
                                    </a>
                                    <button type="button"
                                            data-delete-url="{{ route('obats.destroy', $obat) }}"
                                            data-delete-title="Hapus Data Obat"
                                            data-delete-message="Yakin ingin menghapus obat &quot;{{ $obat->nama_obat }}&quot;?{{ $obat->kunjungans_count > 0 ? " {$obat->kunjungans_count} riwayat kunjungan terkait juga akan ikut terhapus." : '' }}"
                                            onclick="openDeleteModalFromButton(this)"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 transition-colors">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-slate-700">Tidak ada data obat ditemukan.</p>
                                <p class="text-xs text-slate-500 mt-1">Ubah filter pencarian atau tambahkan data obat baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($obats->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $obats->links() }}
            </div>
        @endif
    </div>
@endsection
