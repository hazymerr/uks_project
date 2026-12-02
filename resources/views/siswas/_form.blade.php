@php
    $siswa ??= null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    {{-- Nama Lengkap --}}
    <div class="md:col-span-2">
        <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama Lengkap Siswa <span class="text-rose-600">*</span>
        </label>
        <input type="text"
            id="nama"
            name="nama"
            value="{{ old('nama', $siswa?->nama) }}"
            placeholder="Contoh: Ahmad Fauzan"
            required
            class="w-full px-3.5 py-2.5 rounded-xl border @error('nama') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        @error('nama')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kelas --}}
    <div>
        <label for="kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kelas <span class="text-rose-600">*</span>
        </label>
        <input type="text"
               id="kelas"
               name="kelas"
               list="kelas-options"
               value="{{ old('kelas', $siswa?->kelas) }}"
               placeholder="Contoh: XI PPLG 1"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('kelas') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <datalist id="kelas-options">
            <option value="X PPLG 1">
            <option value="XI PPLG 1">
            <option value="XI PPLG 2">
            <option value="XII PPLG 1">
        </datalist>
        @error('kelas')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jurusan --}}
    <div>
        <label for="jurusan" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jurusan <span class="text-rose-600">*</span>
        </label>
        <input type="text"
               id="jurusan"
               name="jurusan"
               list="jurusan-options"
               value="{{ old('jurusan', $siswa?->jurusan) }}"
               placeholder="Contoh: PPLG, TJKT, DKV"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('jurusan') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <datalist id="jurusan-options">
            <option value="PPLG">
            <option value="TJKT">
            <option value="DKV">
            <option value="AKL">
            <option value="MPLB">
            <option value="BDP">
        </datalist>
        @error('jurusan')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis Kelamin --}}
    <div>
        <span class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jenis Kelamin <span class="text-rose-600">*</span>
        </span>
        @php
            $selectedGender = old('jenis_kelamin', $siswa?->jenis_kelamin ?? 'Laki-laki');
        @endphp
        <div class="grid grid-cols-2 gap-3">
            @foreach (['Laki-laki', 'Perempuan'] as $gender)
                <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-300 cursor-pointer hover:bg-slate-50 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/60 transition">
                    <input type="radio"
                           name="jenis_kelamin"
                           value="{{ $gender }}"
                           @checked($selectedGender === $gender)
                           class="text-teal-600 focus:ring-teal-500">
                    <span class="text-sm font-medium text-slate-700">{{ $gender }}</span>
                </label>
            @endforeach
        </div>
        @error('jenis_kelamin')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nomor HP --}}
    <div>
        <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-1.5">
            No. HP Siswa / Orang Tua <span class="text-xs font-normal text-slate-400">(Opsional)</span>
        </label>
        <input type="text"
               id="no_hp"
               name="no_hp"
               value="{{ old('no_hp', $siswa?->no_hp) }}"
               placeholder="Contoh: 081234567890"
               class="w-full px-3.5 py-2.5 rounded-xl border @error('no_hp') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        @error('no_hp')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>
