@php
    $isEdit = isset($user);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $user->name ?? '') }}"
               required
               placeholder="Masukkan nama petugas UKS"
               class="w-full rounded-xl border @error('name') border-rose-400 @else border-slate-300 @enderror px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
        @error('name')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Email <span class="text-rose-500">*</span>
        </label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email', $user->email ?? '') }}"
               required
               placeholder="petugas@ukskatelizer.test"
               class="w-full rounded-xl border @error('email') border-rose-400 @else border-slate-300 @enderror px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
        @error('email')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Password @if(!$isEdit)<span class="text-rose-500">*</span>@else<span class="text-xs font-normal text-slate-400">(Kosongkan jika tidak diubah)</span>@endif
        </label>
        <input type="password"
               id="password"
               name="password"
               {{ $isEdit ? '' : 'required' }}
               placeholder="Minimal 8 karakter"
               class="w-full rounded-xl border @error('password') border-rose-400 @else border-slate-300 @enderror px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
        @error('password')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Konfirmasi Password @if(!$isEdit)<span class="text-rose-500">*</span>@endif
        </label>
        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               {{ $isEdit ? '' : 'required' }}
               placeholder="Ulangi password"
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/15 focus:outline-none">
    </div>
</div>
