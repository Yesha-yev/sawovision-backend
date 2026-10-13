<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Penyakit - SawoVision</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#EAEAEA] font-sans text-slate-800 antialiased min-h-screen p-4 md:p-6 flex items-center justify-center">

    <!-- Container Utama App Layout -->
    <div class="w-full max-w-[1280px] h-[calc(100vh-3rem)] flex gap-6">

        <!-- ================= SIDEBAR KIRI ================= -->
        <aside
            class="w-72 bg-white rounded-3xl p-6 flex flex-col justify-between shadow-sm border border-slate-200/60 shrink-0">
            <div>
                <!-- Logo SawoVision -->
                <div class="flex items-center gap-3 mb-10 px-2">
                    <div
                        class="w-9 h-9 bg-emerald-800 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                        🌱
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">
                        Sawo<span class="text-emerald-700 underline underline-offset-4 decoration-2">Vision</span>
                    </span>
                </div>

                <!-- Navigasi Menu -->
                <nav class="space-y-2">
                    <a href="{{ route('klasifikasi.create') }}"
                        class="flex items-center gap-3 px-4 py-3 bg-[#0E3B21] text-white font-medium text-sm rounded-2xl shadow-md transition-all duration-200">
                        <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                        <span>Klasifikasi Penyakit</span>
                    </a>

                    <a href="{{ route('riwayat.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 font-medium text-sm rounded-2xl transition-all duration-200">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Riwayat Penyakit</span>
                    </a>

                    <a href="{{ route('artikel.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 font-medium text-sm rounded-2xl transition-all duration-200">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span>Artikel Edukasi</span>
                    </a>
                </nav>
            </div>

            <!-- Profile & Logout -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="flex items-center gap-3 px-2">
                    <div
                        class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white border-2 border-slate-200 shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800 leading-tight">
                            {{ Auth::user()->name ?? 'Anjelia Dwi Cahyani' }}
                        </h4>
                        <p class="text-xs text-slate-400 font-medium">Petani</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-2 py-2 text-slate-600 hover:text-red-600 font-medium text-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= KONTEN UTAMA KANAN ================= -->
        <main class="flex-1 flex flex-col gap-4 overflow-hidden">

            <!-- Header Top Bar -->
            <header class="w-full">
                <div class="bg-[#0E3B21] text-white px-6 py-3.5 rounded-3xl inline-block shadow-md">
                    <h1 class="text-base font-semibold tracking-wide">Klasifikasi Penyakit</h1>
                </div>
            </header>

            <!-- Box Area Klasifikasi (Background dikembalikan ke radial gradient persis sebelumnya) -->
            <div
                class="flex-1 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#BAC3B9] via-[#DCE6DA] to-[#EEF3ED] rounded-3xl p-8 flex flex-col justify-between shadow-sm relative overflow-y-auto border border-white/60">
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
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Form Upload -->
                <form action="{{ route('klasifikasi.store') }}" method="POST" enctype="multipart/form-data"
                    id="klasifikasiForm">
                    @csrf

                    <div
                        class="bg-[#DCE6DA]/90 backdrop-blur-md rounded-2xl p-4 border border-slate-300/60 shadow-sm transition-all focus-within:ring-2 focus-within:ring-emerald-600">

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

            </div>
        </main>

    </div>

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
</body>

</html>
