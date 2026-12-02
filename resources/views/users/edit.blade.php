@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit Akun User')
@section('page-subtitle', 'Perbarui informasi akun dan hak akses pengguna')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('users._form', ['user' => $user])

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('users.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm shadow-teal-600/20 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
