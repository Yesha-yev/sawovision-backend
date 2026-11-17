<x-panel-layout title="Dashboard">
    @php
        $cards = [
            [
                'label' => 'Total Petani',
                'value' => $stats['total_petani'] ?? 0,
                'desc' => 'Jumlah seluruh akun petani terdaftar',
                'highlight' => true,
            ],
            [
                'label' => 'Petani Aktif',
                'value' => $stats['petani_aktif'] ?? 0,
                'desc' => 'Petani dengan status akun aktif',
                'highlight' => false,
            ],
            [
                'label' => 'Total Klasifikasi',
                'value' => $stats['total_klasifikasi'] ?? 0,
                'desc' => 'Keseluruhan riwayat tes penyakit',
                'highlight' => false,
            ],
            [
                'label' => 'Klasifikasi Hari Ini',
                'value' => $stats['klasifikasi_hari_ini'] ?? 0,
                'desc' => 'Jumlah diagnosa dilakukan hari ini',
                'highlight' => false,
            ],
        ];

        $maks = max(1, $perPenyakit->max('total') ?? 0);
    @endphp

    <!-- Greeting Section -->
    <div class="mb-2">
        <h2 class="text-xl font-bold text-slate-900">
            Selamat datang, <span class="text-emerald-800">{{ auth()->user()->name }}</span>! 👋
        </h2>
        <p class="text-xs text-slate-500">Berikut adalah ringkasan aktivitas sistem SawoVision terkini.</p>
    </div>

    <!-- Ringkasan Kartu Stat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($cards as $card)
            <div class="p-5 rounded-2xl border shadow-sm flex flex-col justify-between transition duration-200 {{ $card['highlight'] ? 'bg-[#0E3B21] text-white border-[#0E3B21]' : 'bg-white text-slate-800 border-slate-200/60' }}">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="text-xs font-semibold {{ $card['highlight'] ? 'text-emerald-200' : 'text-slate-500' }}">
                            {{ $card['label'] }}
                        </h4>
                        <div class="text-2xl md:text-3xl font-extrabold mt-1">
                            {{ number_format($card['value']) }}
                        </div>
                    </div>
                    <div class="p-2 rounded-xl {{ $card['highlight'] ? 'bg-white/10 text-white' : 'bg-slate-100 text-slate-600' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-[11px] mt-4 {{ $card['highlight'] ? 'text-slate-300' : 'text-slate-400' }}">
                    {{ $card['desc'] }}
                </p>
            </div>
        @endforeach
    </div>

    <!-- Layout 2 Kolom Konten -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Klasifikasi Terbaru (Tabel) -->
        <section class="lg:col-span-7 bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Klasifikasi Terbaru</h3>
                    <p class="text-xs text-slate-400">5 riwayat diagnosa tanaman sawo terakhir</p>
                </div>
                <a href="{{ route('admin.hasil.index') }}" class="px-3 py-1.5 text-xs font-semibold text-[#0E3B21] bg-emerald-50 hover:bg-emerald-100 rounded-xl transition">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($terbaru as $item)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                        <div class="min-w-0 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold shrink-0">
                                🌱
                            </div>
                            <div class="truncate">
                                <div class="text-xs font-bold text-slate-800 truncate">
                                    {{ $item->user?->name ?? 'Petani' }}
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    {{ $item->classified_at ? \Carbon\Carbon::parse($item->classified_at)->format('d M Y, H:i') : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <div class="text-xs font-bold text-slate-800">
                                {{ $item->result ?? ($item->disease->name ?? '-') }}
                            </div>
                            <span class="inline-block mt-0.5 px-2 py-0.5 text-[10px] font-bold text-emerald-800 bg-emerald-50 rounded-lg border border-emerald-200/50">
                                {{ number_format(($item->confidence > 1 ? $item->confidence : $item->confidence * 100), 1) }}%
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-slate-400">
                        Belum ada data klasifikasi yang tercatat.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Distribusi Hasil Klasifikasi (Progress Bar) -->
        <section class="lg:col-span-5 bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col gap-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Klasifikasi per Hasil</h3>
                <p class="text-xs text-slate-400">Persentase & total deteksi per penyakit</p>
            </div>

            <div class="space-y-4">
                @forelse ($perPenyakit as $row)
                    @php
                        $percent = round(($row['total'] / $maks) * 100);
                        $isHealthy = strtolower($row['nama']) === 'healthy' || strtolower($row['nama']) === 'sehat';
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-700">{{ $row['nama'] }}</span>
                            <span class="font-bold text-slate-900">{{ $row['total'] }} Kali</span>
                        </div>
                        <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden flex">
                            <div class="h-full rounded-full transition-all duration-500 {{ $isHealthy ? 'bg-emerald-500' : 'bg-[#0E3B21]' }}"
                                 style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-slate-400">
                        Belum ada statistik diagnosa.
                    </div>
                @endforelse
            </div>

            <!-- Fast Action Shortcut Buttons -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                <a href="{{ route('admin.petani.index') }}"
                   class="flex-1 text-center py-2.5 px-4 bg-[#0E3B21] hover:bg-[#155430] text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Kelola Akun Petani
                </a>
                <a href="{{ route('admin.artikel.index') }}"
                   class="flex-1 text-center py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Kelola Artikel
                </a>
            </div>
        </section>

    </div>
</x-panel-layout>
