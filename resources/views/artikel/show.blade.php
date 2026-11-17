<x-panel-layout title="Artikel Edukasi">
    @php
        $kembali = auth()->user()->role === 'admin' ? route('admin.artikel.index') : route('artikel.index');
    @endphp

    <!-- Card Container Utama -->
    <div class="bg-white/90 backdrop-blur-sm rounded-3xl p-6 md:p-10 shadow-sm border border-slate-100 w-full space-y-6">

        <!-- Tombol Kembali -->
        <div>
            <a href="{{ $kembali }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-[#0E3B21] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Section Judul & Tanggal -->
        <div class="max-w-3xl space-y-2">
            <h1 class="text-xl md:text-2xl font-bold text-slate-900 leading-snug">
                {{ $article->title }}
            </h1>
            <p class="text-xs text-slate-400 font-medium">
                {{ $article->created_at?->translatedFormat('d F Y') ?? $article->created_at?->format('d/m/Y') }}
            </p>
        </div>

        <!-- Gambar Artikel (Ukuran Proporsional di Tengah) -->
        @if ($article->image_path)
            <div class="flex justify-center py-2">
                <div class="overflow-hidden rounded-2xl w-full max-w-md h-56 md:h-64 bg-slate-100 border border-slate-200/60 shadow-xs">
                    <img src="{{ asset('storage/'.$article->image_path) }}"
                         alt="{{ $article->title }}"
                         class="w-full h-full object-cover">
                </div>
            </div>
        @endif

        <!-- Isi Artikel (HTML Purified) -->
        <div class="artikel-isi text-xs md:text-sm text-slate-600 leading-relaxed space-y-4 pt-2 text-justify">
            {!! $article->isiHtml() !!}
        </div>

    </div>
</x-panel-layout>
