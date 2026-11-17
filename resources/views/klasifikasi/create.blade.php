<x-panel-layout title="Klasifikasi Penyakit">

    <!-- Tombol Klasifikasi Baru -->
    <div class="flex justify-start">
        <a href="{{ route('klasifikasi.create') }}"
            class="flex items-center gap-2 px-5 py-2.5 bg-[#0E3B21] hover:bg-[#155430] text-white font-medium text-xs rounded-2xl shadow-md transition-all active:scale-95">
            <span>+ Klasifikasi Baru</span>
        </a>
    </div>

    <!-- TAMPILAN AWAL (KONTEN TENGAH) -->
    <div class="flex flex-col items-center justify-center my-auto py-6">
        <div class="w-24 h-24 mb-3 flex items-center justify-center drop-shadow-md">
            <img src="{{ asset('images/bot-mascot.png') }}" alt="SawoVision Bot"
                class="w-full h-full object-contain"
                onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/4712/4712109.png';">
        </div>

        <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-1 flex items-center gap-2">
            Halo, Petani! <span class="text-emerald-600">🌱</span>
        </h2>
        <p class="text-slate-600 text-sm md:text-base font-medium">
            Mau cek penyakit sawomu?
        </p>
    </div>

    <!-- Notification Error jika ada -->
    @if ($errors->any())
        <div class="mb-2 p-3 bg-red-100 text-red-700 text-xs rounded-xl">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Form Upload -->
    <form action="{{ route('klasifikasi.store') }}" method="POST" enctype="multipart/form-data" id="klasifikasiForm">
        @csrf

        <div class="bg-[#DCE6DA]/90 backdrop-blur-md rounded-2xl p-4 border border-slate-300/60 shadow-sm transition-all focus-within:ring-2 focus-within:ring-emerald-600">

            <div class="mb-2">
                <label for="image-upload"
                    class="block text-xs font-medium text-slate-500 cursor-pointer hover:text-slate-700"
                    id="upload-label">
                    Unggah gambarmu...
                </label>

                <div id="image-preview-container"
                    class="hidden mt-2 flex items-center gap-3 bg-white/70 p-2 rounded-xl border border-slate-200">
                    <img id="image-preview"
                        class="w-16 h-16 object-cover rounded-lg border border-slate-300" alt="Preview">
                    <span id="file-name"
                        class="text-xs font-semibold text-slate-700 truncate max-w-xs"></span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-300/40">
                <label for="image-upload"
                    class="cursor-pointer p-2 text-slate-700 hover:text-emerald-800 transition rounded-lg hover:bg-black/5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <input id="image-upload" name="gambar" type="file" accept="image/*"
                        class="hidden" required onchange="handleImageSelect(event)" />
                </label>

                <button type="submit"
                    class="p-2.5 bg-slate-300/80 hover:bg-[#0E3B21] hover:text-white text-slate-700 rounded-xl transition duration-200 shadow-sm active:scale-95 flex items-center justify-center">
                    <svg class="w-5 h-5 transform rotate-45 -mt-0.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>

        </div>
    </form>

    <script>
        function handleImageSelect(event) {
            const input = event.target;
            const preview = document.getElementById('image-preview');
            const previewContainer = document.getElementById('image-preview-container');
            const fileName = document.getElementById('file-name');
            const uploadLabel = document.getElementById('upload-label');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    fileName.textContent = file.name;
                    previewContainer.classList.remove('hidden');
                    uploadLabel.textContent = "Gambar siap diklasifikasi:";
                }
                reader.readAsDataURL(file);
            }
        }
    </script>

</x-panel-layout>
