<x-panel-layout title="Riwayat Penyakit">
    <!-- Alpine JS Wrapper untuk Modal Detail, Modal Hapus, & Pop-up Sukses -->
    <div x-data="{
            openModal: false,
            openDeleteModal: false,
            openSuccessModal: {{ session('success') ? 'true' : 'false' }},
            selectedData: {},
            deleteActionUrl: ''
         }" class="space-y-6">

        <!-- Container Utama Tabel -->
        <div class="space-y-6">

            <!-- Toolbar (Search Bar) -->
            <div class="flex items-center justify-between">
                <form method="GET" action="{{ route('riwayat.index') }}" class="relative w-full md:w-72">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama penyakit..."
                           class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0A4D28]/20 focus:border-[#0A4D28]">
                </form>
            </div>

            <!-- Tabel Riwayat -->
            <div class="overflow-x-auto rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-sm">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#C5D19A] text-slate-800 text-xs sm:text-sm font-semibold">
                            <th class="py-3.5 px-4 sm:px-6 rounded-l-xl whitespace-nowrap">Nama Penyakit</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Tingkat Confidence</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Tanggal</th>
                            <th class="py-3.5 px-4 sm:px-6 text-center rounded-r-xl whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-700">
                        @forelse ($histories as $item)
                            @php
                                $disease = $item->disease
                                    ?? \App\Models\Disease::where('name', $item->result ?? $item->disease_name)->first();

                                $recs = $disease->recommendations
                                    ?? \App\Models\Recommendation::where('disease_id', $disease->id ?? 0)->get();

                                $causesText = $disease->causes ?? $disease->cause ?? 'Informasi penyebab belum tersedia.';
                                $descText = $disease->description ?? 'Informasi deskripsi belum tersedia.';
                                $symptomsText = $disease->symptoms ?? 'Informasi gejala belum tersedia.';
                                $recArray = $recs->pluck('content')->toArray();
                            @endphp

                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-medium text-slate-800">
                                    {{ $item->result }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ number_format($item->confidence, 1) }}%
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-slate-500 whitespace-nowrap">
                                    {{ $item->classified_at ? $item->classified_at->format('d M Y H:i') : $item->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Lihat -->
                                        <button type="button"
                                                @click="selectedData = {
                                                    title: '{{ addslashes($item->result) }}',
                                                    confidence: '{{ number_format($item->confidence, 1) }}%',
                                                    date: '{{ $item->classified_at ? $item->classified_at->format('d F Y H:i') : $item->created_at->format('d F Y H:i') }}',
                                                    image: '{{ asset('storage/' . $item->image_path) }}',
                                                    description: '{{ addslashes($descText) }}',
                                                    symptoms: '{{ addslashes($symptomsText) }}',
                                                    causes: '{{ addslashes($causesText) }}',
                                                    recommendations: {{ json_encode($recArray) }}
                                                }; openModal = true"
                                                class="bg-[#0A4D28] hover:bg-[#07361c] text-white px-4 py-1.5 rounded-lg text-xs font-medium transition shadow-sm cursor-pointer">
                                            Lihat
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <button type="button"
                                                @click="deleteActionUrl = '{{ route('riwayat.destroy', $item) }}'; openDeleteModal = true"
                                                class="bg-[#A80000] hover:bg-[#850000] text-white px-4 py-1.5 rounded-lg text-xs font-medium transition shadow-sm cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400 italic">
                                    @if ($search !== '')
                                        Tidak ada riwayat untuk "{{ $search }}".
                                    @else
                                        Belum ada riwayat klasifikasi.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pt-2">
                {{ $histories->links() }}
            </div>

        </div>

        <!-- MODAL POPUP DETAIL RIWAYAT -->
        <div x-show="openModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-4 backdrop-blur-xs"
             style="display: none;">

            <div @click.away="openModal = false"
                 class="bg-white rounded-3xl p-4 sm:p-6 md:p-8 max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl space-y-4">

                <!-- Tanggal Klasifikasi di Bagian Paling Atas -->
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                        <svg class="w-4 h-4 text-[#0A4D28] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Tanggal Klasifikasi: <strong class="text-slate-800" x-text="selectedData.date"></strong></span>
                    </div>

                    <button type="button" @click="openModal = false" class="text-slate-400 hover:text-slate-600 transition cursor-pointer p-1 rounded-lg hover:bg-slate-100 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Section Atas: Gambar Proporsional + Ringkasan Hasil -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-stretch">
                    <div class="md:col-span-5 h-48 sm:h-[220px] rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 bg-white">
                        <img :src="selectedData.image" alt="Hasil Klasifikasi Sawo" class="w-full h-full object-cover object-center">
                    </div>

                    <div class="md:col-span-7 bg-[#F2F6ED] p-4 sm:p-5 rounded-2xl border border-slate-200/60 flex flex-col justify-center space-y-3">
                        <div>
                            <span class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">HASIL KLASIFIKASI</span>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 leading-tight" x-text="selectedData.title"></h2>
                        </div>

                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white text-[#0A4D28] border border-emerald-200/80 shadow-2xs">
                                Tingkat Confidence: <strong class="ml-1 font-bold" x-text="selectedData.confidence"></strong>
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            Terdeteksi indikasi penyakit berdasarkan analisis model AI. Lakukan penanganan dan pencegahan secara dini.
                        </p>
                    </div>
                </div>

                <!-- Section Informasi Penyakit -->
                <div class="bg-[#F2F6ED] p-4 sm:p-6 rounded-2xl border border-slate-200/60 space-y-4">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 border-b border-slate-200/80 pb-2">Informasi Penyakit</h3>

                    <div class="space-y-1">
                        <h4 class="text-xs font-bold text-slate-800">Deskripsi:</h4>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="selectedData.description"></p>
                    </div>

                    <div class="space-y-1">
                        <h4 class="text-xs font-bold text-slate-800">Gejala:</h4>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="selectedData.symptoms"></p>
                    </div>

                    <div class="space-y-1">
                        <h4 class="text-xs font-bold text-slate-800">Penyebab:</h4>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="selectedData.causes"></p>
                    </div>
                </div>

                <!-- Section Rekomendasi Penanganan -->
                <div class="bg-[#F2F6ED] p-4 sm:p-6 rounded-2xl border border-slate-200/60 space-y-3">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 border-b border-slate-200/80 pb-2">Rekomendasi Penanganan</h3>

                    <template x-if="selectedData.recommendations && selectedData.recommendations.length > 0">
                        <ul class="list-disc list-inside text-xs text-slate-600 space-y-1.5 leading-relaxed">
                            <template x-for="(rec, index) in selectedData.recommendations" :key="index">
                                <li x-text="rec"></li>
                            </template>
                        </ul>
                    </template>
                    <template x-if="!selectedData.recommendations || selectedData.recommendations.length === 0">
                        <p class="text-xs text-slate-400 italic">Rekomendasi penanganan belum tersedia.</p>
                    </template>
                </div>

                <!-- Tombol OK -->
                <div class="flex justify-end pt-1">
                    <button type="button"
                            @click="openModal = false"
                            class="w-full sm:w-auto bg-[#0A4D28] hover:bg-[#07361c] text-white px-8 py-2 rounded-xl text-xs font-semibold shadow-md transition cursor-pointer">
                        OK
                    </button>
                </div>

            </div>
        </div>

        <!-- MODAL POPUP KONFIRMASI HAPUS (SESUAI DESAIN ACUAN) -->
        <div x-show="openDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-xs"
             style="display: none;">

            <div @click.away="openDeleteModal = false"
                 class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full shadow-2xl text-center space-y-6 border border-slate-100">

                <!-- Teks Pertanyaan Konfirmasi -->
                <p class="text-sm sm:text-base font-semibold text-slate-800 leading-snug pt-2 px-2">
                    Apakah anda yakin ingin menghapus riwayat ini?
                </p>

                <!-- Tombol Aksi (Batal & Hapus) -->
                <div class="flex items-center justify-center gap-3 sm:gap-4 pb-1">
                    <!-- Tombol Batal (Hijau Tua) -->
                    <button type="button"
                            @click="openDeleteModal = false"
                            class="flex-1 sm:flex-none bg-[#0A4D28] hover:bg-[#07361c] text-white px-7 py-2.5 rounded-xl text-xs font-semibold shadow-md transition cursor-pointer">
                        Batal
                    </button>

                    <!-- Tombol Hapus (Merah Tua) -->
                    <form :action="deleteActionUrl" method="POST" class="flex-1 sm:flex-none">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-[#A80000] hover:bg-[#850000] text-white px-7 py-2.5 rounded-xl text-xs font-semibold shadow-md transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <!-- MODAL POPUP SUKSES HAPUS -->
        <div x-show="openSuccessModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-xs"
             style="display: none;">

            <div @click.away="openSuccessModal = false"
                 class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full shadow-2xl text-center space-y-6 border border-slate-100">

                <!-- Pesan Berhasil -->
                <p class="text-sm sm:text-base font-semibold text-slate-800 pt-2">
                    {{ session('success') ?? 'Riwayat Berhasil dihapus' }}
                </p>

                <!-- Tombol OK Hijau Tua -->
                <div class="flex justify-center pb-1">
                    <button type="button"
                            @click="openSuccessModal = false"
                            class="w-full sm:w-auto bg-[#0A4D28] hover:bg-[#07361c] text-white px-8 py-2 rounded-xl text-xs font-semibold shadow-md transition cursor-pointer">
                        OK
                    </button>
                </div>

            </div>
        </div>

    </div>
</x-panel-layout>
