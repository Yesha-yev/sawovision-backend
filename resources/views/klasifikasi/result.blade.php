<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Klasifikasi Penyakit - SawoVision</title>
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

                    <a href="#"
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

            <!-- Box Area Klasifikasi -->
            <div
                class="flex-1 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#BAC3B9] via-[#DCE6DA] to-[#EEF3ED] rounded-3xl p-6 md:p-8 flex flex-col gap-5 shadow-sm relative overflow-y-auto border border-white/60">

                <!-- Tombol Klasifikasi Baru -->
                <div class="flex justify-start">
                    <a href="{{ route('klasifikasi.create') }}"
                        class="flex items-center gap-2 px-5 py-2.5 bg-[#0E3B21] hover:bg-[#155430] text-white font-medium text-xs rounded-2xl shadow-md transition-all active:scale-95">
                        <span>+ Klasifikasi Baru</span>
                    </a>
                </div>

                <!-- CONTAINER CARD HASIL DIAGNOSA -->
                <div class="flex flex-col gap-4">

                    <!-- Section Top: Gambar & Hasil Diagnosa/Confidence -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-stretch">
                        <!-- Gambar Sawo -->
                        <div
                            class="md:col-span-5 h-[220px] rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 bg-white">
                            <img src="{{ asset('storage/' . ($history->image_path ?? $classificationHistory->image_path)) }}"
                                alt="Hasil Klasifikasi Sawo" class="w-full h-full object-cover object-center">
                        </div>

                        <!-- Card Hasil & Confidence -->
                        <div
                            class="md:col-span-7 bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col justify-center">
                            <p class="text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">Hasil
                                Klasifikasi</p>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">
                                {{ $history->result ?? ($classificationHistory->disease->name ?? $classificationHistory->disease_name) }}
                            </h3>
                            <div
                                class="flex items-center gap-2 bg-emerald-50 text-emerald-900 px-3 py-1.5 rounded-xl border border-emerald-200/60 w-fit mb-3">
                                <span class="text-xs font-medium">Tingkat Confidence:</span>
                                <span class="text-xs font-bold">
                                    {{ number_format(($history->confidence ?? ($classificationHistory->confidence ?? 0)) > 1 ? $history->confidence ?? $classificationHistory->confidence : ($history->confidence ?? ($classificationHistory->confidence ?? 0)) * 100, 1) }}%
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Terdeteksi indikasi penyakit berdasarkan analisis model AI. Lakukan penanganan dan
                                pencegahan secara dini.
                            </p>
                        </div>
                    </div>

                    <!-- Card Informasi Penyakit (Deskripsi, Gejala, Penyebab) -->
                    <div
                        class="bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col gap-3">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2">
                            Informasi Penyakit
                        </h3>

                        <!-- Deskripsi -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-800 mb-0.5">Deskripsi:</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $history->disease->description ?? ($classificationHistory->disease->description ?? 'Deskripsi belum tersedia.') }}
                            </p>
                        </div>

                        <!-- Gejala -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-800 mb-0.5">Gejala:</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $history->disease->symptoms ?? ($classificationHistory->disease->symptoms ?? 'Gejala belum tersedia.') }}
                            </p>
                        </div>

                        <!-- Penyebab -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-800 mb-0.5">Penyebab:</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $history->disease->causes ?? ($classificationHistory->disease->causes ?? 'Penyebab belum tersedia.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Rekomendasi Penanganan -->
                    <div class="bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60">
                        <h3 class="text-base font-bold text-slate-900 mb-2 border-b border-slate-100 pb-2">
                            Rekomendasi Penanganan
                        </h3>
                        @php
                            $recs =
                                $history->disease->recommendations ??
                                ($classificationHistory->disease->recommendations ?? null);
                        @endphp

                        @if (isset($recs) && count($recs) > 0)
                            <ul class="list-disc list-inside text-xs text-slate-600 space-y-1.5 leading-relaxed">
                                @foreach ($recs as $rec)
                                    <li>{{ $rec->content ?? $rec->recommendation }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-xs text-slate-600 leading-relaxed italic">
                                Rekomendasi penanganan belum tersedia di database.
                            </p>
                        @endif
                    </div>

                </div>

            </div>
        </main>

    </div>

</body>

</html>
