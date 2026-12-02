<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — UKSkatelizer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white rounded-lg border border-gray-200 p-6 space-y-5">
        <div>
            <h1 class="text-xl font-bold text-gray-900">UKSkatelizer</h1>
            <p class="text-xs text-gray-500 mt-0.5">Masuk sebagai Petugas UKS</p>
        </div>

        @if(session('success'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="email"
                       placeholder="petugas@ukskatelizer.test"
                       class="w-full rounded-md border @error('email') border-red-400 @else border-gray-300 @enderror px-3 py-2 text-sm focus:border-teal-600 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full rounded-md border @error('password') border-red-400 @else border-gray-300 @enderror px-3 py-2 text-sm focus:border-teal-600 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-md bg-teal-600 hover:bg-teal-700 text-white font-medium text-sm py-2 cursor-pointer">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
