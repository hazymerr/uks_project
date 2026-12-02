@extends('layouts.app')

@section('title', 'Edit Kunjungan')
@section('page-title', 'Edit Data Kunjungan')
@section('page-subtitle', 'Perbarui catatan kunjungan, keluhan, atau obat yang diberikan')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Edit Catatan Kunjungan</h2>
                <a href="{{ route('kunjungans.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('kunjungans.update', $kunjungan) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                @include('kunjungans._form', ['kunjungan' => $kunjungan])

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('kunjungans.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm shadow-teal-600/20 transition-colors">
                        Perbarui Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
