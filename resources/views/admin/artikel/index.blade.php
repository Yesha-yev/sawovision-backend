<x-panel-layout title="Artikel Edukasi">

    <div x-data="{
        showDeleteModal: false,
        showSuccessModal: {{ session('success') ? 'true' : 'false' }},
        successMessage: '{{ session('success') }}',
        activeDeleteForm: null,
        triggerDelete(formElement) {
            this.activeDeleteForm = formElement;
            this.showDeleteModal = true;
        },
        confirmDelete() {
            if (this.activeDeleteForm) {
                this.activeDeleteForm.submit();
            }
        }
    }">

        <!-- Main Card Container -->
        <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm p-5 md:p-7">

            <!-- Top Control Bar: Search & + Tambah Artikel -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-6">

                <!-- Search Input (Filter Langsung di Halaman) -->
                <div class="relative flex-1 max-w-xs">
                    <input type="text" data-search-input="artikel" autocomplete="off" aria-label="Cari judul artikel"
                        placeholder="Cari judul artikel..."
                        class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Tombol + Tambah Artikel -->
                <a href="{{ route('admin.artikel.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0E3B21] hover:bg-[#145c34] px-5 py-2.5 text-xs font-semibold text-white shadow-md transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Artikel</span>
                </a>
            </div>

            <!-- Table Section -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#C2F0CE] text-slate-800">
                            <th class="py-3.5 px-5 font-bold rounded-l-xl w-16">No</th>
                            <th class="py-3.5 px-5 font-bold">Judul</th>
                            <th class="py-3.5 px-5 font-bold">Deskripsi</th>
                            <th class="py-3.5 px-5 font-bold w-44">Tanggal</th>
                            <th class="py-3.5 px-5 font-bold text-center rounded-r-xl w-36">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($articles as $index => $article)
                            <tr data-search-item="artikel" class="hover:bg-slate-50/80 transition-colors">

                                <!-- No -->
                                <td data-search-no class="py-3.5 px-5 font-medium text-slate-700">
                                    {{ $articles->firstItem() + $index }}
                                </td>

                                <!-- Judul -->
                                <td data-search-field class="py-3.5 px-5 font-medium text-slate-800 max-w-[230px] truncate">
                                    {{ $article->title }}
                                </td>

                                <!-- Deskripsi -->
                                <td class="py-3.5 px-5 text-slate-600 max-w-[260px] truncate">
                                    {{ Str::limit(strip_tags($article->content ?? $article->body ?? $article->description ?? '-'), 45) }}
                                </td>

                                <!-- Tanggal -->
                                <td class="py-3.5 px-5 text-slate-700 font-medium whitespace-nowrap">
                                    {{ $article->created_at?->translatedFormat('d M Y  H:i') ?? '-' }}
                                </td>

                                <!-- Action Icons: Lihat (Mata), Ubah (Pensil), Hapus (Tong Sampah) -->
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center justify-center gap-3">

                                        <!-- Ikon Mata (Lihat Artikel) -->
                                        <a href="{{ route('artikel.show', $article) }}" title="Lihat Artikel"
                                            class="text-slate-700 hover:text-[#0E3B21] transition p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <!-- Ikon Pensil (Ubah Artikel) -->
                                        <a href="{{ route('admin.artikel.edit', $article) }}" title="Ubah Artikel"
                                            class="text-emerald-700 hover:text-emerald-900 transition p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <!-- Ikon Tempat Sampah (Hapus Artikel) -->
                                        <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}" x-ref="deleteForm{{ $article->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" title="Hapus Artikel"
                                                @click="triggerDelete($refs.deleteForm{{ $article->id }})"
                                                class="text-red-500 hover:text-red-700 transition p-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 font-medium">
                                    Belum ada artikel.
                                </td>
                            </tr>
                        @endforelse

                        <!-- Pesan hasil pencarian kosong (ditampilkan oleh public/js/pencarian.js) -->
                        <tr data-search-empty="artikel" style="display: none">
                            <td colspan="5" class="py-10 text-center text-slate-400 font-medium">
                                Artikel tidak ditemukan
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if ($articles->hasPages())
                <div class="mt-6 pt-4 border-t border-slate-100">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>

        <!-- ================= MODAL KONFIRMASI HAPUS ================= -->
        <div x-show="showDeleteModal" x-cloak
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-3xl shadow-xl max-w-sm w-full p-8 text-center border border-slate-100"
                @click.outside="showDeleteModal = false">

                <h3 class="text-base font-bold text-slate-800 mb-8 leading-snug px-2">
                    Apakah anda yakin ingin menghapus artikel ini?
                </h3>

                <div class="flex items-center justify-center gap-3">
                    <button type="button" @click="showDeleteModal = false"
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition min-w-[90px]">
                        Batal
                    </button>

                    <button type="button" @click="confirmDelete()"
                        class="px-6 py-2.5 bg-[#B91C1C] hover:bg-red-800 text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95 min-w-[110px]">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- ================= MODAL SUKSES ================= -->
        <div x-show="showSuccessModal" x-cloak
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-3xl shadow-xl max-w-sm w-full p-8 text-center border border-slate-100"
                @click.outside="showSuccessModal = false">

                <h3 class="text-base font-bold text-slate-800 mb-6 leading-snug"
                    x-text="successMessage.replace(/\.$/, '')">
                </h3>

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
