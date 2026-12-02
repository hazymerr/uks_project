@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page-title', 'Pengaturan Akun')
@section('page-subtitle', 'Perbarui password akun Anda secara berkala untuk menjaga keamanan')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-6">
        <div class="pb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Ganti Password</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Akun: <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                (<span class="font-mono">{{ auth()->user()->email }}</span>)
            </p>
        </div>

        <form action="{{ route('account.password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Password Saat Ini <span class="text-rose-500">*</span>
                </label>
                <input type="password"
                       id="current_password"
                       name="current_password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password saat ini"
                       class="w-full rounded-xl border @error('current_password') border-rose-400 @else border-slate-300 @enderror px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
                @error('current_password')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Password Baru <span class="text-rose-500">*</span>
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border @error('password') border-rose-400 @else border-slate-300 @enderror px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Konfirmasi Password Baru <span class="text-rose-500">*</span>
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Ulangi password baru"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm shadow-teal-600/20 transition cursor-pointer">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
@endsection
