<x-panel-layout title="Tambah Akun Petani">

    <div class="flex items-center justify-center my-auto py-4">
        <!-- Card Tambah Akun -->
        <div class="w-full max-w-2xl bg-white rounded-3xl shadow-md border border-slate-200/60 overflow-hidden">

            <!-- Header Card Hijau Gelap -->
            <div class="bg-[#0E3B21] px-6 py-4 flex items-center justify-between text-white">
                <h2 class="text-base font-semibold tracking-wide">Tambah Akun</h2>
                <a href="{{ route('admin.petani.index') }}"
                   class="text-white/80 hover:text-white transition p-1 rounded-lg hover:bg-white/10"
                   title="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
            </div>

            <!-- Form Body -->
            <form method="POST" action="{{ route('admin.petani.store') }}" class="p-6 md:p-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                        @error('name')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password (dengan tombol intip mata) -->
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="new-password"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Password">
                                <!-- Ikon Mata Terbuka -->
                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Dicoret -->
                                <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Minimal 8 karakter.
                        </p>
                        @error('password')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Username
                        </label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="off"
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                        <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">
                            Huruf, angka, strip (-) dan garis bawah (_). Dipakai petani untuk login.
                        </p>
                        @error('username')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password (dengan tombol intip mata) -->
                    <div x-data="{ showConfirm: false }">
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required autocomplete="new-password"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                            <button type="button" @click="showConfirm = !showConfirm"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Password">
                                <!-- Ikon Mata Terbuka -->
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Dicoret -->
                                <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Footer / Tombol Simpan -->
                <div class="mt-8 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.petani.index') }}"
                       class="px-5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-7 py-2.5 bg-[#0E3B21] hover:bg-[#145c34] text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-panel-layout>
