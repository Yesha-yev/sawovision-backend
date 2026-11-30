<x-panel-layout title="Artikel Edukasi">
    <div class="bg-white/90 backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100 space-y-6">

        <!-- Toolbar: Search Bar & Sort By -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <!-- Search Bar -->
            <div class="relative w-full sm:w-72">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari judul artikel..." data-search-input="artikel" autocomplete="off" aria-label="Cari judul artikel"
                       class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0A4D28]/20 focus:border-[#0A4D28]">
            </div>
        </div>

        <!-- Content Grid -->
        @if ($articles->isEmpty())
            <div class="rounded-2xl bg-slate-50 p-12 text-center border border-dashed border-slate-200">
                <p class="text-slate-700 font-medium">Belum ada artikel.</p>
                <p class="text-xs text-slate-400 mt-1">Artikel tentang tanaman sawo akan muncul di sini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($articles as $article)
                    <a href="{{ route('artikel.show', $article) }}" data-search-item="artikel"
                       class="group block bg-white rounded-2xl p-3 border border-slate-100 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition duration-200">

                        <!-- Gambar Artikel -->
                        <div class="overflow-hidden rounded-xl h-44 w-full bg-slate-100 mb-3">
                            @if ($article->image_path)
                                <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}"
                                     loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-[#DCE6DA] text-4xl">🌱</div>
                            @endif
                        </div>

                        <!-- Info Teks -->
                        <div class="px-1 space-y-1.5">
                            <!-- Tanggal Artikel -->
                            <div class="text-[11px] text-slate-400 font-medium">
                                {{ $article->created_at?->translatedFormat('d F Y') ?? $article->created_at?->format('d/m/Y') }}
                            </div>

                            <!-- Judul Artikel -->
                            <h3 data-search-field class="font-bold text-sm text-slate-900 leading-snug line-clamp-2 group-hover:text-[#0A4D28] transition">
                                {{ $article->title }}
                            </h3>

                            <!-- Ringkasan Artikel -->
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                {{ method_exists($article, 'ringkasan') ? $article->ringkasan(140) : \Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 140) }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pesan hasil pencarian kosong (ditampilkan oleh public/js/pencarian.js) -->
            <div data-search-empty="artikel" style="display: none"
                 class="rounded-2xl bg-slate-50 p-12 text-center border border-dashed border-slate-200">
                <p class="text-slate-700 font-medium">Artikel tidak ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Coba kata kunci lain.</p>
            </div>

            <!-- Pagination -->
            <div class="pt-4">
                {{ $articles->links() }}
            </div>
        @endif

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
