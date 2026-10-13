<x-panel-layout title="Artikel Edukasi">
    @php
        $kembali = auth()->user()->role === 'admin' ? route('admin.artikel.index') : route('artikel.index');
    @endphp

    <a href="{{ $kembali }}" class="mb-4 inline-block text-sm text-[#0E3B21] underline">&larr; Kembali</a>

    <article class="max-w-3xl overflow-hidden rounded-2xl bg-white shadow-sm">
        @if ($article->image_path)
            <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}"
                 class="max-h-80 w-full object-cover bg-gray-100">
        @endif

        <div class="p-5 md:p-8">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $article->title }}</h1>
            <div class="mt-1 text-xs text-gray-400">{{ $article->created_at?->format('d/m/Y') }}</div>

            {{-- isiHtml() sudah dibersihkan (HTMLPurifier), jadi aman ditampilkan sebagai HTML --}}
            <div class="artikel-isi mt-5 text-sm md:text-base text-gray-700">{!! $article->isiHtml() !!}</div>
        </div>
    </article>
</x-panel-layout>
