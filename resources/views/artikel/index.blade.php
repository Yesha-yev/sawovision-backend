<x-panel-layout title="Artikel Edukasi">
    @if ($articles->isEmpty())
        <div class="rounded-2xl bg-white/70 p-10 text-center">
            <p class="text-gray-700 font-medium">Belum ada artikel.</p>
            <p class="text-sm text-gray-500 mt-1">Artikel tentang tanaman sawo akan muncul di sini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($articles as $article)
                <a href="{{ route('artikel.show', $article) }}"
                   class="block overflow-hidden rounded-2xl bg-white shadow-sm hover:shadow-md transition">
                    @if ($article->image_path)
                        <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}"
                             loading="lazy" class="h-40 w-full object-cover bg-gray-100">
                    @else
                        <div class="flex h-40 w-full items-center justify-center bg-[#DCE6DA] text-5xl">🌱</div>
                    @endif

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 line-clamp-2">{{ $article->title }}</h3>
                        <p class="mt-2 text-sm text-gray-500 line-clamp-3">{{ $article->ringkasan(140)}}</p>
                        <div class="mt-3 text-xs text-gray-400">{{ $article->created_at?->format('d/m/Y') }}</div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
</x-panel-layout>
