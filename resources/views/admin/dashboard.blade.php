<x-panel-layout title="Dashboard Admin">
    @php
        $cards = [
            ['label' => 'Total Petani', 'value' => $stats['total_petani']],
            ['label' => 'Petani Aktif', 'value' => $stats['petani_aktif']],
            ['label' => 'Total Klasifikasi', 'value' => $stats['total_klasifikasi']],
            ['label' => 'Klasifikasi Hari Ini', 'value' => $stats['klasifikasi_hari_ini']],
        ];

        $maks = max(1, $perPenyakit->max('total') ?? 0);
    @endphp

    <p class="mb-6 text-sm text-gray-700">Selamat datang, <span class="font-semibold">{{ auth()->user()->name }}</span>.</p>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">
        @foreach ($cards as $card)
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <div class="text-xs text-gray-500">{{ $card['label'] }}</div>
                <div class="mt-1 text-2xl md:text-3xl font-bold text-[#0E3B21]">{{ $card['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
        {{-- Jumlah per hasil --}}
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-4">Klasifikasi per Hasil</h3>

            <div class="space-y-4">
                @foreach ($perPenyakit as $row)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">{{ $row['nama'] }}</span>
                            <span class="font-semibold text-gray-800">{{ $row['total'] }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $row['nama'] === 'Healthy' ? 'bg-emerald-500' : 'bg-[#0E3B21]' }}"
                                 style="width: {{ round($row['total'] / $maks * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 5 klasifikasi terbaru --}}
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800">Klasifikasi Terbaru</h3>
                <a href="{{ route('admin.hasil.index') }}" class="text-sm text-[#0E3B21] underline">Lihat semua</a>
            </div>

            @forelse ($terbaru as $item)
                <div class="flex items-center justify-between gap-3 py-3 {{ $loop->first ? '' : 'border-t border-gray-100' }}">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">{{ $item->user?->name ?? '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $item->classified_at?->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-semibold text-gray-800">{{ $item->result }}</div>
                        <div class="text-xs text-gray-500">{{ number_format($item->confidence, 1) }}%</div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada klasifikasi.</p>
            @endforelse
        </section>
    </div>

    {{-- Pintasan --}}
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.petani.index') }}"
           class="rounded-full bg-[#0E3B21] px-5 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
            Kelola Akun Petani
        </a>
        <a href="{{ route('admin.hasil.index') }}"
           class="rounded-full bg-white px-5 py-2 text-sm font-semibold text-[#0E3B21] shadow-sm hover:shadow-md transition">
            Hasil Klasifikasi
        </a>
    </div>
</x-panel-layout>