<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hasil Klasifikasi</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4 space-y-6">
        <div class="bg-white p-6 rounded shadow">
            <img src="{{ asset('storage/'.$history->image_path) }}" class="w-full max-w-sm rounded mb-4"
                 alt="Gambar buah sawo yang diunggah">

            <p class="text-lg">
                Hasil klasifikasi: <span class="font-bold">{{ $history->result }}</span>
            </p>
            <p class="text-gray-600">
                Tingkat confidence: {{ number_format($history->confidence, 2) }}%
            </p>
        </div>

        @if ($history->disease)
            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold text-lg mb-2">Informasi Penyakit</h3>
                <p class="mb-1"><span class="font-medium">Deskripsi:</span> {{ $history->disease->description }}</p>
                <p class="mb-1"><span class="font-medium">Gejala:</span> {{ $history->disease->symptoms }}</p>
                <p><span class="font-medium">Penyebab:</span> {{ $history->disease->causes }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold text-lg mb-2">Rekomendasi Penanganan</h3>
                <ul class="list-disc list-inside space-y-1">
                    @forelse ($history->disease->recommendations as $rec)
                        <li>{{ $rec->content }}</li>
                    @empty
                        <li class="text-gray-500">Belum ada rekomendasi untuk penyakit ini.</li>
                    @endforelse
                </ul>
            </div>
        @else
            <div class="bg-yellow-50 p-4 rounded text-yellow-800">
                Informasi penyakit untuk hasil "{{ $history->result }}" belum tersedia di database.
            </div>
        @endif

        <a href="{{ route('klasifikasi.create') }}" class="text-green-700 underline">
            Klasifikasikan gambar lain
        </a>
    </div>
</x-app-layout>
