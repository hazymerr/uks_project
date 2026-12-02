@extends('layouts.app')

@section('title', 'Detail Petugas UKS')
@section('page-title', 'Detail Akun Petugas UKS')
@section('page-subtitle', 'Informasi lengkap akun Petugas UKS')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-6">
        <div class="flex items-start justify-between gap-4 pb-5 border-b border-slate-100">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                <p class="text-sm font-mono text-slate-500 mt-0.5">{{ $user->email }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800">Petugas UKS</span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <dt class="text-xs font-semibold text-slate-500 uppercase">Hak Akses</dt>
                <dd class="mt-1 font-semibold text-slate-800">
                    Petugas UKS (Akses Penuh CRUD &amp; Laporan)
                </dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <dt class="text-xs font-semibold text-slate-500 uppercase">Terdaftar Sejak</dt>
                <dd class="mt-1 font-semibold text-slate-800">
                    {{ $user->created_at?->translatedFormat('d F Y, H:i') }}
                </dd>
            </div>
        </dl>

        <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
            <a href="{{ route('users.index') }}"
               class="px-4 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                Kembali
            </a>
            <a href="{{ route('users.edit', $user) }}"
               class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                Edit Petugas
            </a>
        </div>
    </div>
@endsection
