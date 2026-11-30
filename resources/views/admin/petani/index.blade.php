<x-panel-layout title="Kelola Akun Petani">

    <!-- Header Control: Search Bar & Button Tambah -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.petani.index') }}" class="w-full sm:w-auto flex-1 max-w-md">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    data-search-input="petani" autocomplete="off" aria-label="Cari nama petani"
                    placeholder="Cari nama petani..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200/80 rounded-2xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </form>

        <!-- Button Tambah Akun -->
        <a href="{{ route('admin.petani.create') }}"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-[#0E3B21] px-5 py-2.5 text-xs font-semibold text-white shadow-md hover:bg-[#145c34] transition active:scale-95 shrink-0">
            <span>+ Tambah Akun Petani</span>
        </a>
    </div>

    <!-- Main Table & Modal Handler via AlpineJS -->
    <div x-data="{
        showConfirmModal: false,
        showSuccessModal: {{ session('success') ? 'true' : 'false' }},
        successMessage: '{{ session('success') }}',
        activeForm: null,
        targetStatus: false,

        triggerToggle(formElement, isActive) {
            this.activeForm = formElement;
            this.targetStatus = !isActive;
            this.showConfirmModal = true;
        },
        confirmToggle() {
            if (this.activeForm) {
                this.activeForm.submit();
            }
        }
    }">

        <!-- Container Table -->
        <div class="bg-white rounded-3xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead>
                        <tr class="bg-[#C2F0CE] text-slate-800">
                            <th class="py-3.5 px-5 font-bold">No</th>
                            <th class="py-3.5 px-5 font-bold">Nama</th>
                            <th class="py-3.5 px-5 font-bold">Username</th>
                            <th class="py-3.5 px-5 font-bold">Status</th>
                            <th class="py-3.5 px-5 font-bold text-center">Riwayat</th>
                            <th class="py-3.5 px-5 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($petani as $index => $item)
                            <tr data-search-item="petani" class="hover:bg-slate-50/70 transition-colors">
                                <!-- Nomor -->
                                <td data-search-no class="py-3.5 px-5 font-semibold text-slate-500">
                                    {{ method_exists($petani, 'firstItem') ? $petani->firstItem() + $index : $index + 1 }}
                                </td>

                                <!-- Nama (hanya kolom ini yang dicari) -->
                                <td data-search-field class="py-3.5 px-5 font-bold text-slate-800">
                                    {{ $item->name }}
                                </td>

                                <!-- Username -->
                                <td class="py-3.5 px-5 text-slate-600 font-medium">
                                    {{ $item->username }}
                                </td>

                                <!-- Status Toggle -->
                                <td class="py-3.5 px-5">
                                    <form method="POST" action="{{ route('admin.petani.toggle-active', $item) }}" x-ref="toggleForm{{ $item->id }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="button"
                                            @click="triggerToggle($refs.toggleForm{{ $item->id }}, {{ $item->is_active ? 'true' : 'false' }})"
                                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $item->is_active ? 'bg-emerald-600' : 'bg-slate-300' }}">
                                            <span class="sr-only">Toggle status</span>
                                            <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $item->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                        </button>
                                        <span class="text-xs font-semibold {{ $item->is_active ? 'text-emerald-700' : 'text-slate-400' }}">
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </form>
                                </td>

                                <!-- Jumlah Riwayat -->
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-lg bg-slate-100 font-bold text-slate-700">
                                        {{ $item->classification_histories_count ?? 0 }}
                                    </span>
                                </td>

                                <!-- Aksi: Detail & Ubah Password -->
                                <td class="py-3.5 px-5">
                                    <div x-data="{
                                            showDetailModal: false,
                                            showPasswordModal: {{ old('petani_id') == $item->id && $errors->has('password') ? 'true' : 'false' }},
                                            showPass: false,
                                            showConfirmPass: false
                                         }"
                                         class="flex items-center justify-center gap-2">

                                        <!-- Tombol Lihat Detail Akun -->
                                        <button type="button" @click="showDetailModal = true"
                                            class="p-1.5 text-slate-500 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition"
                                            title="Lihat Detail Akun">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <!-- Tombol Edit (Ubah Password) -->
                                        <button type="button" @click="showPasswordModal = true"
                                            class="p-1.5 text-slate-500 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition"
                                            title="Ubah Password">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                        </button>

                                        <!-- ================= POPUP DETAIL AKUN ================= -->
                                        <div x-show="showDetailModal" x-cloak
                                            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
                                            <div class="bg-white rounded-3xl shadow-xl max-w-2xl w-full overflow-hidden text-left border border-slate-100"
                                                @click.outside="showDetailModal = false">

                                                <!-- Header Hijau Gelap -->
                                                <div class="bg-[#0E3B21] px-7 py-4 flex items-center justify-between text-white">
                                                    <h3 class="font-semibold text-base tracking-wide">Detail Akun</h3>
                                                    <button type="button" @click="showDetailModal = false"
                                                        class="text-white/80 hover:text-white transition p-1 rounded-lg hover:bg-white/10">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <!-- Isi Detail Grid 2 Kolom -->
                                                <div class="p-7 md:p-9 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 text-xs">

                                                    <!-- Nama Lengkap -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Nama Lengkap</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-700 font-medium">
                                                            {{ $item->name }}
                                                        </div>
                                                    </div>

                                                    <!-- Role -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Role</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-700 font-medium">
                                                            Petani
                                                        </div>
                                                    </div>

                                                    <!-- Username -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Username</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-700 font-medium">
                                                            {{ $item->username }}
                                                        </div>
                                                    </div>

                                                    <!-- Status Akun -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Status Akun</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl font-bold {{ $item->is_active ? 'text-emerald-700' : 'text-red-600' }}">
                                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                                        </div>
                                                    </div>

                                                    <!-- Total Klasifikasi -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Total Klasifikasi</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-700 font-medium">
                                                            {{ $item->classification_histories_count ?? 0 }} Kali
                                                        </div>
                                                    </div>

                                                    <!-- Terdaftar Pada Tanggal -->
                                                    <div>
                                                        <label class="block font-semibold text-slate-800 mb-1.5">Terdaftar Pada Tanggal</label>
                                                        <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-700 font-medium">
                                                            {{ $item->created_at ? $item->created_at->translatedFormat('d F Y, H:i') : '-' }}
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <!-- ================= POPUP EDIT AKUN (UBAH PASSWORD) ================= -->
                                        <div x-data="{ showConfirmPassModal: false }"
                                            x-show="showPasswordModal" x-cloak
                                            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
                                            <div class="bg-white rounded-3xl shadow-xl max-w-2xl w-full overflow-hidden text-left border border-slate-100"
                                                @click.outside="if (!showConfirmPassModal) showPasswordModal = false">

                                                <!-- Header Hijau Gelap -->
                                                <div class="bg-[#0E3B21] px-7 py-4 flex items-center justify-between text-white">
                                                    <h3 class="font-semibold text-base tracking-wide">Edit Akun</h3>
                                                    <button type="button" @click="showPasswordModal = false"
                                                        class="text-white/80 hover:text-white transition p-1 rounded-lg hover:bg-white/10">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <form x-ref="passwordForm{{ $item->id }}"
                                                    @submit.prevent="showConfirmPassModal = true"
                                                    method="POST" action="{{ route('admin.petani.password', $item) }}" class="p-7 md:p-9">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="petani_id" value="{{ $item->id }}">

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 text-xs">

                                                        <!-- Nama (Read-Only) -->
                                                        <div>
                                                            <label class="block font-semibold text-slate-800 mb-1.5">Nama</label>
                                                            <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-600 font-medium select-none">
                                                                {{ $item->name }}
                                                            </div>
                                                        </div>

                                                        <!-- Role (Read-Only) -->
                                                        <div>
                                                            <label class="block font-semibold text-slate-800 mb-1.5">Role</label>
                                                            <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-600 font-medium select-none">
                                                                Petani
                                                            </div>
                                                        </div>

                                                        <!-- Username (Read-Only) -->
                                                        <div>
                                                            <label class="block font-semibold text-slate-800 mb-1.5">Username</label>
                                                            <div class="w-full px-3.5 py-2.5 bg-slate-100/90 border border-slate-200/80 rounded-xl text-slate-600 font-medium select-none">
                                                                {{ $item->username }}
                                                            </div>
                                                        </div>

                                                        <!-- Password Baru (Editable + Show/Hide) -->
                                                        <div>
                                                            <label class="block font-semibold text-slate-800 mb-1.5">Password Baru</label>
                                                            <div class="relative">
                                                                <input :type="showPass ? 'text' : 'password'" name="password" required
                                                                    class="w-full pl-3.5 pr-9 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                                                                <button type="button" @click="showPass = !showPass"
                                                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                                                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                    </svg>
                                                                    <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <p class="text-[11px] text-slate-400 mt-1">Minimal 8 karakter.</p>
                                                            @if (old('petani_id') == $item->id && $errors->has('password'))
                                                                <p class="text-[11px] text-red-600 mt-1">{{ $errors->first('password') }}</p>
                                                            @endif
                                                        </div>

                                                        <!-- Konfirmasi Password -->
                                                        <div class="sm:col-span-2 sm:w-1/2 sm:mx-auto">
                                                            <label class="block font-semibold text-slate-800 mb-1.5">Konfirmasi Password</label>
                                                            <div class="relative">
                                                                <input :type="showConfirmPass ? 'text' : 'password'" name="password_confirmation" required
                                                                    class="w-full pl-3.5 pr-9 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                                                                <button type="button" @click="showConfirmPass = !showConfirmPass"
                                                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                                                    <svg x-show="!showConfirmPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                    </svg>
                                                                    <svg x-show="showConfirmPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <!-- Footer Buttons: Batal (Kiri) & Simpan (Kanan) -->
                                                    <div class="flex items-center justify-between mt-8 pt-2">
                                                        <button type="button" @click="showPasswordModal = false"
                                                            class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition">
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                            class="px-7 py-2.5 bg-[#0E3B21] hover:bg-[#145c34] text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>

                                            <!-- ================= POPUP KONFIRMASI UBAH PASSWORD ================= -->
                                            <div x-show="showConfirmPassModal" x-cloak
                                                class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-[60]">
                                                <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 text-center border border-slate-100"
                                                    @click.outside="showConfirmPassModal = false">

                                                    <h3 class="text-base font-bold text-slate-800 mb-8 leading-snug px-2">
                                                        Apakah anda yakin ingin mengubah password ini?
                                                    </h3>

                                                    <div class="flex items-center justify-center gap-3">
                                                        <button type="button" @click="showConfirmPassModal = false"
                                                            class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition min-w-[90px]">
                                                            Batal
                                                        </button>
                                                        <button type="button" @click="$refs.passwordForm{{ $item->id }}.submit()"
                                                            class="px-6 py-2.5 bg-[#0E3B21] hover:bg-[#155430] text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95 min-w-[110px]">
                                                            Ya, Yakin
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400 font-medium">
                                    {{ request('search') ? 'Nama tidak ditemukan' : 'Belum ada data akun petani yang terdaftar.' }}
                                </td>
                            </tr>
                        @endforelse

                        <!-- Pesan hasil pencarian kosong (ditampilkan oleh public/js/pencarian.js) -->
                        <tr data-search-empty="petani" style="display: none">
                            <td colspan="6" class="py-10 text-center text-slate-400 font-medium">
                                Nama tidak ditemukan
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Section -->
            @if(method_exists($petani, 'hasPages') && $petani->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $petani->links() }}
                </div>
            @endif
        </div>

        <!-- ================= MODAL KONFIRMASI (AKTIF/NONAKTIF) ================= -->
        <div x-show="showConfirmModal" x-cloak
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-3xl shadow-xl max-w-sm w-full p-8 text-center border border-slate-100"
                @click.outside="showConfirmModal = false">

                <!-- Title Text -->
                <h3 class="text-base font-bold text-slate-800 mb-8 leading-snug px-2"
                    x-text="targetStatus ? 'Apakah anda ingin mengaktifkan akun ini?' : 'Apakah anda ingin menonaktifkan akun ini?'">
                </h3>

                <!-- Buttons -->
                <div class="flex items-center justify-center gap-3">
                    <button type="button" @click="showConfirmModal = false"
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition min-w-[90px]">
                        Batal
                    </button>

                    <button type="button" @click="confirmToggle()"
                        :class="targetStatus ? 'bg-[#0E3B21] hover:bg-[#155430]' : 'bg-red-600 hover:bg-red-700'"
                        class="px-6 py-2.5 text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95 min-w-[110px]"
                        x-text="targetStatus ? 'Ya, Aktifkan' : 'Ya, Nonaktifkan'">
                    </button>
                </div>
            </div>
        </div>

        <!-- ================= MODAL SUKSES ================= -->
        <div x-show="showSuccessModal" x-cloak
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-3xl shadow-xl max-w-sm w-full p-8 text-center border border-slate-100"
                @click.outside="showSuccessModal = false">

                <!-- Success Message tanpa titik tertinggal -->
                <h3 class="text-base font-bold text-slate-800 mb-6 leading-snug">
                    <template x-if="successMessage.toLowerCase().includes('nonaktif')">
                        <span>
                            <span x-text="successMessage.replace(/dinonaktifkan|nonaktifkan|nonaktif|\./gi, '').trim()"></span>
                            <span class="text-red-600 font-extrabold ml-1">Dinonaktifkan</span>
                        </span>
                    </template>
                    <template x-if="!successMessage.toLowerCase().includes('nonaktif')">
                        <span x-text="successMessage"></span>
                    </template>
                </h3>

                <!-- OK Button -->
                <div class="flex justify-center">
                    <button type="button" @click="showSuccessModal = false"
                        class="px-8 py-2 bg-[#0E3B21] hover:bg-[#155430] text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95 min-w-[90px]">
                        OK
                    </button>
                </div>
            </div>
        </div>

    </div>

        <script>
    /* Pencarian langsung: hanya menampilkan baris/kartu yang cocok dengan kata yang diketik. */
    (function () {
        function normal(teks) {
            return (teks || '').toString().toLowerCase().replace(/\s+/g, ' ').trim();
        }

        function pasang(input) {
            var grup = input.getAttribute('data-search-input');
            var items = Array.prototype.slice.call(
                document.querySelectorAll('[data-search-item="' + grup + '"]')
            );
            var kosong = document.querySelector('[data-search-empty="' + grup + '"]');

            function teksItem(el) {
                var fields = el.querySelectorAll('[data-search-field]');
                if (!fields.length) return normal(el.textContent);
                var teks = '';
                Array.prototype.forEach.call(fields, function (f) { teks += ' ' + f.textContent; });
                return normal(teks);
            }

            var teks = items.map(teksItem);
            var nomorAsli = items.map(function (el) {
                var no = el.querySelector('[data-search-no]');
                return no ? no.textContent : null;
            });

            function saring() {
                var q = normal(input.value);
                var tampil = 0;
                items.forEach(function (el, i) {
                    var cocok = q === '' || teks[i].indexOf(q) !== -1;
                    el.style.display = cocok ? '' : 'none';
                    var no = el.querySelector('[data-search-no]');
                    if (no && nomorAsli[i] !== null) {
                        if (q === '') no.textContent = nomorAsli[i];
                        else if (cocok) no.textContent = tampil + 1;
                    }
                    if (cocok) tampil++;
                });
                if (kosong) kosong.style.display = (items.length > 0 && tampil === 0) ? '' : 'none';
            }

            input.addEventListener('input', saring);
            input.addEventListener('search', saring);
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' && !input.form) e.preventDefault();
            });
            saring();
        }

        function mulai() {
            Array.prototype.forEach.call(document.querySelectorAll('[data-search-input]'), pasang);
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai);
        else mulai();
    })();
    </script>

</x-panel-layout>
