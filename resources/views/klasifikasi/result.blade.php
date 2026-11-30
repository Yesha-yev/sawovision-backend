<x-panel-layout title="Hasil Klasifikasi Penyakit">

    @php
        // Mengambil objek data dari berbagai kemungkinan variabel controller
        $data = $classificationHistory ?? $history ?? $item ?? null;

        // Mengambil objek penyakit (Disease)
        $disease = $data?->disease ?? null;

        // Mengambil nama penyakit
        $diseaseName = $data?->result ?? $disease?->name ?? $data?->disease_name ?? 'Penyakit Tidak Diketahui';

        // Mengambil path gambar
        $imagePath = $data?->image_path ?? null;

        // Mengukur persentase confidence
        $rawConfidence = $data?->confidence ?? 0;
        $confidencePercent = $rawConfidence > 1 ? $rawConfidence : $rawConfidence * 100;

        // Mengambil rekomendasi
        $recs = $disease?->recommendations ?? null;
    @endphp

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
            <div class="md:col-span-5 h-[220px] rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 bg-slate-100 flex items-center justify-center">
                @if($imagePath)
                    <img src="{{ asset('storage/' . $imagePath) }}"
                        alt="Hasil Klasifikasi Sawo" class="w-full h-full object-cover object-center">
                @else
                    <span class="text-xs text-slate-400">Gambar tidak ditemukan</span>
                @endif
            </div>

            <!-- Card Hasil & Confidence -->
            <div class="md:col-span-7 bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col justify-center">
                <p class="text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">
                    Hasil Klasifikasi
                </p>
                <h3 class="text-xl font-bold text-slate-900 mb-2">
                    {{ $diseaseName }}
                </h3>
                <div class="flex items-center gap-2 bg-emerald-50 text-emerald-900 px-3 py-1.5 rounded-xl border border-emerald-200/60 w-fit mb-3">
                    <span class="text-xs font-medium">Tingkat Confidence:</span>
                    <span class="text-xs font-bold">
                        {{ number_format($confidencePercent, 1) }}%
                    </span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if ($history->result === 'Healthy')
                        Tidak terdeteksi gejala penyakit pada foto ini. Tetap lakukan perawatan rutin dan pantau kondisi buah secara berkala. Hasil ini perkiraan dari foto, bukan diagnosis pasti.
                    @else
                        Terdeteksi indikasi penyakit berdasarkan analisis model AI. Lakukan penanganan dan pencegahan secara dini.
                    @endif
                </p>
            </div>
        </div>

        <!-- Card Informasi Penyakit (Deskripsi, Gejala, Penyebab) -->
        <div class="bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col gap-3">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2">
                Informasi Penyakit
            </h3>

            <!-- Deskripsi -->
            <div>
                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Deskripsi:</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $disease?->description ?? 'Deskripsi belum tersedia.' }}
                </p>
            </div>

            <!-- Gejala -->
            <div>
                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Gejala:</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $disease?->symptoms ?? 'Gejala belum tersedia.' }}
                </p>
            </div>

            <!-- Penyebab -->
            <div>
                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Penyebab:</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $disease?->causes ?? $disease?->cause ?? 'Penyebab belum tersedia.' }}
                </p>
            </div>
        </div>

        <!-- Card Rekomendasi Penanganan -->
        <div class="bg-white/95 backdrop-blur-sm p-5 rounded-2xl shadow-sm border border-slate-200/60">
            <h3 class="text-base font-bold text-slate-900 mb-2 border-b border-slate-100 pb-2">
                Rekomendasi Penanganan
            </h3>

            @if ($recs && count($recs) > 0)
                <ul class="list-disc list-inside text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    @foreach ($recs as $rec)
                        <li>{{ $rec->content ?? $rec->recommendation ?? $rec }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-slate-600 leading-relaxed italic">
                    Rekomendasi penanganan belum tersedia di database.
                </p>
            @endif
        </div>

    </div>

</x-panel-layout>
