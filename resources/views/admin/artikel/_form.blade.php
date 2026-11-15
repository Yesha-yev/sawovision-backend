<div x-data="{
        imagePreview: '{{ $article?->image_path ? asset('storage/'.$article->image_path) : '' }}',
        hapusGambar: false,
        handleImageChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.imagePreview = URL.createObjectURL(file);
                this.hapusGambar = false;
            }
        }
    }"
    class="max-w-3xl mx-auto bg-white rounded-3xl shadow-sm border border-slate-200/70 mb-10">

    <!-- Header Hijau Gelap (Pakai rounded-t-3xl agar tidak butuh overflow-hidden) -->
    <div class="bg-[#0E3B21] rounded-t-3xl px-6 md:px-8 py-4 flex items-center justify-between text-white">
        <h2 class="font-semibold text-sm md:text-base tracking-wide">
            {{ $formTitle ?? ($article ? 'Ubah Artikel Edukasi' : 'Tambah Artikel Edukasi') }}
        </h2>
        <a href="{{ route('admin.artikel.index') }}" title="Kembali"
            class="text-white/80 hover:text-white transition p-1 rounded-lg hover:bg-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>
    </div>

    <!-- Form Content -->
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
        class="p-6 md:p-8 space-y-5 text-xs">
        @csrf
        @if ($article)
            @method('PUT')
        @endif

        <!-- Tanggal -->
        <div>
            <label class="block font-semibold text-slate-800 mb-2">Tanggal</label>
            <div class="inline-block bg-slate-100 border border-slate-200/80 rounded-xl px-5 py-2 text-slate-700 font-medium min-w-[200px]">
                {{ ($article?->created_at ?? now())->translatedFormat('j F Y') }}
            </div>
        </div>

        <!-- Judul -->
        <div>
            <label for="title" class="block font-semibold text-slate-800 mb-2">Judul</label>
            <textarea id="title" name="title" rows="2" required autofocus
                placeholder="Tuliskan judul artikel anda"
                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition resize-none">{{ old('title', $article?->title) }}</textarea>
            <x-input-error :messages="$errors->get('title')" class="mt-1" />
        </div>

        <!-- Upload Foto -->
        <div>
            <label class="block font-semibold text-slate-800 mb-2">Upload Foto <span class="text-slate-400 font-normal">(opsional)</span></label>

            <label for="gambar"
                class="relative flex flex-col items-center justify-center w-full min-h-[130px] rounded-2xl border-2 border-dashed border-slate-200 hover:border-[#0E3B21]/60 bg-slate-50/40 hover:bg-slate-50 cursor-pointer transition p-4">

                <template x-if="imagePreview && !hapusGambar">
                    <div class="flex flex-col items-center text-center">
                        <img :src="imagePreview" alt="Preview Gambar" class="max-h-40 rounded-xl object-cover mb-2 shadow-xs">
                        <span class="text-[11px] font-semibold text-[#0E3B21]">Klik area ini untuk mengganti gambar</span>
                    </div>
                </template>

                <template x-if="!imagePreview || hapusGambar">
                    <div class="flex flex-col items-center justify-center text-center py-2">
                        <svg class="w-8 h-8 text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-xs font-medium text-slate-700">Upload Gambar</span>
                        <span class="text-[11px] text-slate-400 mt-0.5">JPG atau PNG, maksimal 15 MB</span>
                    </div>
                </template>

                <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png"
                    @change="handleImageChange($event)" class="hidden">
            </label>

            @if ($article?->image_path)
                <label class="mt-2.5 inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="hapus_gambar" value="1" x-model="hapusGambar"
                        class="rounded border-slate-300 text-[#0E3B21] focus:ring-[#0E3B21]">
                    <span>Hapus gambar saat ini</span>
                </label>
            @endif

            <x-input-error :messages="$errors->get('gambar')" class="mt-1" />
        </div>

        <!-- Deskripsi / Isi Artikel -->
        <div>
            <label for="editor" class="block font-semibold text-slate-800 mb-2">Deskripsi</label>
            <input type="hidden" name="content" id="content" value="{{ old('content', $article?->isiHtml()) }}">
            <div class="rounded-2xl border border-slate-200 bg-white">
                <div id="editor" class="min-h-[180px] text-xs text-slate-800"></div>
            </div>
            <x-input-error :messages="$errors->get('content')" class="mt-1" />
        </div>

        <!-- Tombol Batal & Simpan -->
        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <a href="{{ route('admin.artikel.index') }}"
                class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-600 text-xs font-semibold rounded-xl shadow-xs transition">
                Batal
            </a>

            <button type="submit"
                class="px-8 py-2.5 bg-[#0E3B21] hover:bg-[#145c34] text-white text-xs font-semibold rounded-xl shadow-md transition active:scale-95">
                Simpan
            </button>
        </div>
    </form>
</div>
