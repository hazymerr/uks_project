<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — UKSkatelizer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased flex flex-col">
    {{-- Top Navigation --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="h-14 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6 min-w-0">
                    <a href="{{ route('dashboard') }}" class="text-base font-bold text-teal-700 tracking-tight shrink-0">
                        UKSkatelizer
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm">
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('siswas.index') }}"
                           class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('siswas.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Siswa
                        </a>
                        <a href="{{ route('obats.index') }}"
                           class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('obats.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Obat
                        </a>
                        <a href="{{ route('kunjungans.index') }}"
                           class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('kunjungans.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Kunjungan
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('users.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Akun Petugas UKS
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3 text-sm shrink-0">
                    <span class="hidden sm:inline text-xs text-gray-500">
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('account.password.edit') }}"
                       class="px-2.5 py-1.5 rounded-md text-xs font-medium {{ request()->routeIs('account.password.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                        Password
                    </a>
                    <button type="button"
                            onclick="openLogoutModal()"
                            class="px-2.5 py-1.5 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">
                        Keluar
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <nav class="md:hidden flex items-center gap-1 pb-2.5 overflow-x-auto text-xs">
                <a href="{{ route('dashboard') }}"
                   class="px-2.5 py-1 rounded-md font-medium shrink-0 {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('siswas.index') }}"
                   class="px-2.5 py-1 rounded-md font-medium shrink-0 {{ request()->routeIs('siswas.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Siswa
                </a>
                <a href="{{ route('obats.index') }}"
                   class="px-2.5 py-1 rounded-md font-medium shrink-0 {{ request()->routeIs('obats.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Obat
                </a>
                <a href="{{ route('kunjungans.index') }}"
                   class="px-2.5 py-1 rounded-md font-medium shrink-0 {{ request()->routeIs('kunjungans.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Kunjungan
                </a>
                <a href="{{ route('users.index') }}"
                   class="px-2.5 py-1 rounded-md font-medium shrink-0 {{ request()->routeIs('users.*') ? 'bg-teal-50 text-teal-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    Akun Petugas UKS
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6 space-y-5">
        <div class="border-b border-gray-200 pb-3">
            <h1 class="text-xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
            @hasSection('page-subtitle')
                <p class="text-xs text-gray-500 mt-0.5">@yield('page-subtitle')</p>
            @endif
        </div>

        @if(session('success'))
            <div class="flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold text-emerald-700 cursor-pointer">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center justify-between gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-800">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold text-red-700 cursor-pointer">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40">
        <div class="w-full max-w-sm bg-white rounded-lg border border-gray-200 shadow-lg p-5 space-y-4">
            <div>
                <h3 id="delete-modal-title" class="text-base font-bold text-gray-900">Konfirmasi Hapus</h3>
                <p id="delete-modal-message" class="mt-1 text-sm text-gray-600">Yakin ingin menghapus data ini?</p>
            </div>

            <form id="delete-modal-form" method="POST" action="" class="flex items-center justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-3.5 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-3.5 py-1.5 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-medium cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    <div id="logout-modal"
         onclick="if (event.target === this) closeLogoutModal()"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40">
        <div class="w-full max-w-sm bg-white rounded-lg border border-gray-200 shadow-lg p-5 space-y-4">
            <div>
                <h3 class="text-base font-bold text-gray-900">Konfirmasi Keluar</h3>
                <p class="mt-1 text-sm text-gray-600">Apakah Anda yakin ingin keluar dari sistem UKSkatelizer?</p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="flex items-center justify-end gap-2">
                @csrf
                <button type="button"
                        onclick="closeLogoutModal()"
                        class="px-3.5 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-3.5 py-1.5 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-medium cursor-pointer">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl, title, message) {
            const modal = document.getElementById('delete-modal');
            document.getElementById('delete-modal-form').action = actionUrl;
            document.getElementById('delete-modal-title').textContent = title || 'Konfirmasi Hapus';
            document.getElementById('delete-modal-message').textContent = message || 'Yakin ingin menghapus data ini?';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openDeleteModalFromButton(button) {
            openDeleteModal(
                button.dataset.deleteUrl || button.dataset.action,
                button.dataset.deleteTitle || button.dataset.title,
                button.dataset.deleteMessage || button.dataset.message
            );
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openLogoutModal() {
            const modal = document.getElementById('logout-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
                closeLogoutModal();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
