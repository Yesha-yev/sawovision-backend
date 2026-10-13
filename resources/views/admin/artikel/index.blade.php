<x-panel-layout title="Kelola Artikel">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600">{{ $articles->total() }} artikel</p>

        <a href="{{ route('admin.artikel.create') }}"
           class="inline-flex items-center rounded-full bg-[#0E3B21] px-5 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
            + Tambah Artikel
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3 font-medium">Gambar</th>
                    <th class="p-3 font-medium">Judul</th>
                    <th class="p-3 font-medium">Tanggal</th>
                    <th class="p-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr class="border-t border-gray-100">
                        <td class="p-3">
                            @if ($article->image_path)
                                <img src="{{ asset('storage/'.$article->image_path) }}" alt="" loading="lazy"
                                     class="h-12 w-12 rounded-lg object-cover bg-gray-100">
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#DCE6DA] text-xl">🌱</div>
                            @endif
                        </td>
                        <td class="p-3 font-medium text-gray-800">{{ $article->title }}</td>
                        <td class="p-3 text-gray-500">{{ $article->created_at?->format('d/m/Y') }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('artikel.show', $article) }}" class="text-[#0E3B21] underline">Lihat</a>
                                <a href="{{ route('admin.artikel.edit', $article) }}" class="text-blue-600 underline">Ubah</a>

                                <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}"
                                      onsubmit="return confirm('Hapus artikel ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $articles->links() }}
    </div>
</x-panel-layout>