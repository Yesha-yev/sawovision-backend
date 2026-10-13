<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      class="max-w-2xl space-y-5 rounded-2xl bg-white p-5 md:p-6 shadow-sm">
    @csrf
    @if ($article)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="title" value="Judul" />
        <x-text-input id="title" name="title" type="text" class="block w-full mt-1" :value="old('title', $article?->title)" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="editor" value="Isi Artikel" />
        <input type="hidden" name="content" id="content" value="{{ old('content', $article?->isiHtml()) }}">
        <div class="mt-1 rounded-md bg-white">
            <div id="editor"></div>
        </div>
        <x-input-error :messages="$errors->get('content')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="gambar" value="Gambar (opsional)" />

        @if ($article?->image_path)
            <img src="{{ asset('storage/'.$article->image_path) }}" alt="Gambar saat ini"
                 class="mt-2 mb-2 h-32 rounded-xl object-cover">
            <label class="mb-2 flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-gray-300 text-[#0E3B21] focus:ring-[#0E3B21]">
                Hapus gambar ini
            </label>
        @endif

        <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png"
               class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-full file:border-0 file:bg-[#0E3B21] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
        <p class="mt-1 text-xs text-gray-500">JPG atau PNG, maksimal 15 MB. {{ $article ? 'Pilih file baru untuk mengganti gambar.' : '' }}</p>
        <x-input-error :messages="$errors->get('gambar')" class="mt-1" />
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-full bg-[#0E3B21] px-6 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
            Simpan
        </button>
        <a href="{{ route('admin.artikel.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
    </div>
</form>
