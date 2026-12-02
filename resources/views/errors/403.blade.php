<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — UKSkatelizer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased text-slate-800 flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200/80 shadow-lg p-8 text-center space-y-5">
        <div class="mx-auto w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold tracking-wide">
                ERROR 403
            </span>
            <h1 class="mt-3 text-xl font-extrabold text-slate-900">Akses Ditolak</h1>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                Maaf, akun Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini. Halaman ini hanya tersedia untuk Administrator.
            </p>
        </div>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('dashboard') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>
