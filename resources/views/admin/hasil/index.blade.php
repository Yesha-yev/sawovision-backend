<x-panel-layout title="Hasil Klasifikasi">

    <div x-data="{
        showDetailModal: false,
        detailItem: {
            image: '',
            petaniName: '',
            petaniUsername: '',
            result: '',
            confidence: '',
            date: ''
        },
        openDetail(item) {
            this.detailItem = item;
            this.showDetailModal = true;
        }
    }">

        <!-- Main Card Container -->
        <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm p-5 md:p-7">

            <!-- Top Control Bar: Search & Filter -->
            <form method="GET" action="{{ route('admin.hasil.index') }}"
                class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 mb-6">

                <!-- Search Input -->
                <div class="relative flex-1 max-w-sm">
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Search nama / username petani..."
                        class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 transition">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Right Controls: Filter Hasil & Reset -->
                <div class="flex flex-wrap items-center gap-2.5 text-xs">

                    <!-- Filter Kategori Penyakit / Hasil -->
                    <select name="hasil" onchange="this.form.submit()"
                        class="rounded-full border border-slate-200 bg-white pl-4 pr-8 py-2 text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-600/30">
                        <option value="">Semua Hasil</option>
                        @foreach ($daftarHasil as $nama)
                            <option value="{{ $nama }}" @selected(request('hasil') === $nama)>{{ $nama }}</option>
                        @endforeach
                    </select>

                    <!-- Tombol Filter -->
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0E3B21] hover:bg-[#145c34] px-4 py-2 text-xs font-semibold text-white shadow-xs transition active:scale-95">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12m-9 8h6"></path>
                        </svg>
                        <span>Filter</span>
                    </button>

                    <!-- Tombol Reset -->
                    @if (request()->filled('q') || request()->filled('hasil'))
                        <a href="{{ route('admin.hasil.index') }}"
                            class="rounded-full bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Table Section -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[740px] text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#C2F0CE] text-slate-800">
                            <th class="py-3.5 px-5 font-bold rounded-l-xl w-14">No</th>
                            <th class="py-3.5 px-5 font-bold w-20">Foto</th>
                            <th class="py-3.5 px-5 font-bold">Petani</th>
                            <th class="py-3.5 px-5 font-bold">Nama Penyakit / Hasil</th>
                            <th class="py-3.5 px-5 font-bold">Keyakinan</th>
                            <th class="py-3.5 px-5 font-bold">Tanggal</th>
                            <th class="py-3.5 px-5 font-bold text-center rounded-r-xl w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($histories as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- No -->
                                <td class="py-3.5 px-5 font-medium text-slate-700">
                                    {{ $histories->firstItem() + $index }}
                                </td>

                                <!-- Foto Thumbnail -->
                                <td class="py-3.5 px-5">
                                    <img src="{{ asset('storage/'.$item->image_path) }}" alt="Foto {{ $item->result }}"
                                        loading="lazy"
                                        class="h-11 w-11 rounded-xl object-cover bg-slate-100 border border-slate-200/60">
                                </td>

                                <!-- Petani -->
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-800">{{ $item->user?->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $item->user?->username }}</div>
                                </td>

                                <!-- Nama Penyakit / Hasil -->
                                <td class="py-3.5 px-5">
                                    <span class="font-semibold {{ $item->result === 'Healthy' ? 'text-emerald-700' : 'text-slate-800' }}">
                                        {{ $item->result }}
                                    </span>
                                </td>

                                <!-- Keyakinan -->
                                <td class="py-3.5 px-5 font-medium text-slate-700">
                                    {{ number_format($item->confidence, 1) }}%
                                </td>

                                <!-- Tanggal -->
                                <td class="py-3.5 px-5 text-slate-700 font-medium whitespace-nowrap">
                                    {{ $item->classified_at?->translatedFormat('d M Y  H:i') ?? '-' }}
                                </td>

                                <!-- Aksi: Tombol Lihat -->
                                <td class="py-3.5 px-5 text-center">
                                    <button type="button"
                                        @click="openDetail({
                                            image: '{{ asset('storage/'.$item->image_path) }}',
                                            petaniName: '{{ addslashes($item->user?->name ?? '-') }}',
                                            petaniUsername: '{{ addslashes($item->user?->username ?? '-') }}',
                                            result: '{{ addslashes($item->result) }}',
                                            confidence: '{{ number_format($item->confidence, 1) }}%',
                                            date: '{{ $item->classified_at?->translatedFormat('d F Y, H:i') ?? '-' }}'
                                        })"
                                        class="inline-flex items-center justify-center rounded-lg bg-[#0E3B21] hover:bg-[#145c34] px-5 py-1.5 text-xs font-semibold text-white shadow-xs transition active:scale-95">
                                        Lihat
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400 font-medium">
                                    Tidak ada data yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if ($histories->hasPages())
                <div class="mt-6 pt-4 border-t border-slate-100">
                    {{ $histories->withQueryString()->links() }}
                </div>
            @endif
        </div>

        <!-- ================= POPUP DETAIL RIWAYAT PENYAKIT ================= -->
        <div x-show="showDetailModal" x-cloak
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-3xl shadow-2xl max-w-3xl w-full p-6 md:p-8 text-left border border-slate-100 max-h-[90vh] overflow-y-auto"
                @click.outside="showDetailModal = false">

                <!-- Judul Modal -->
                <h3 class="text-lg font-bold text-slate-900 mb-5">Riwayat Penyakit</h3>

                <!-- Bagian Atas: Foto di Kiri, Informasi Petani & Hasil Klasifikasi di Kanan -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 mb-4 items-stretch">

                    <!-- Foto Hasil Klasifikasi (Kiri) -->
                    <div class="md:col-span-5">
                        <div class="w-full h-56 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/70 shadow-xs flex items-center justify-center">
                            <img :src="detailItem.image" :alt="detailItem.result" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Kolom Kanan: Informasi Petani & Nama Penyakit + Tingkatnya -->
                    <div class="md:col-span-7 flex flex-col justify-between gap-4">

                        <!-- Card Informasi Petani (Atas - Bawah) -->
                        <div class="bg-[#F3F8EC] rounded-2xl p-4 shadow-xs border border-lime-200/40">
                            <h4 class="text-xs font-bold text-slate-800 mb-2">Informasi Petani</h4>
                            <div class="space-y-1 text-xs text-slate-600">
                                <div>
                                    <span class="text-slate-400">Nama Lengkap:</span>
                                    <span class="font-bold text-slate-800 ml-1" x-text="detailItem.petaniName"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400">Username:</span>
                                    <span class="font-semibold text-slate-700 ml-1" x-text="detailItem.petaniUsername"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Nama Penyakit & Tingkat Keyakinan -->
                        <div class="bg-[#F3F8EC] rounded-2xl p-4 shadow-xs border border-lime-200/40 flex-1 flex flex-col justify-center">
                            <h4 class="text-xs font-bold text-slate-800 mb-1.5">Hasil Klasifikasi & Tingkat Keyakinan</h4>
                            <p class="text-sm font-bold text-[#0E3B21] mb-1" x-text="detailItem.result"></p>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tingkat keyakinan deteksi sebesar <span class="font-bold text-slate-800" x-text="detailItem.confidence"></span>.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Bagian Bawah: Card Waktu Klasifikasi Memanjang (Kiri - Kanan) -->
                <div class="bg-[#F3F8EC] rounded-2xl px-5 py-4 shadow-xs border border-lime-200/40 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">Waktu Klasifikasi</span>
                    <span class="font-bold text-slate-800" x-text="detailItem.date"></span>
                </div>

                <!-- Tombol OK di Kanan Bawah -->
                <div class="flex justify-end mt-6">
                    <button type="button" @click="showDetailModal = false"
                        class="px-7 py-2 bg-[#0E3B21] hover:bg-[#145c34] text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95 min-w-[85px]">
                        OK
                    </button>
                </div>

            </div>
        </div>

    </div>

</x-panel-layout>
