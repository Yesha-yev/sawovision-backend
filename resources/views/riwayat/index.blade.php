<x-panel-layout title="Riwayat Penyakit">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-gray-600">{{ $histories->total() }} klasifikasi tersimpan</p>

        <a href="{{ route('klasifikasi.create') }}"
           class="inline-flex items-center rounded-full bg-[#0E3B21] px-5 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
            + Klasifikasi Baru
        </a>
    </div>

    @if ($histories->isEmpty())
        <div class="rounded-2xl bg-white/70 p-10 text-center">
            <p class="text-gray-700 font-medium">Belum ada riwayat klasifikasi.</p>
            <p class="text-sm text-gray-500 mt-1">Unggah foto buah sawo pertamamu untuk mulai mengklasifikasi.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($histories as $item)
                <div class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm hover:shadow-md transition">
                    <a href="{{ route('klasifikasi.show', $item) }}" class="block">
                        <img src="{{ asset('storage/'.$item->image_path) }}"
                             alt="Foto {{ $item->result }}"
                             loading="lazy"
                             class="h-40 w-full object-cover bg-gray-100">

                        <div class="p-4 pb-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-gray-800">{{ $item->result }}</span>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold
                                             {{ $item->result === 'Healthy' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $item->result === 'Healthy' ? 'Sehat' : 'Penyakit' }}
                                </span>
                            </div>

                            <div class="mt-2 text-sm text-gray-500">
                                Keyakinan {{ number_format($item->confidence, 1) }}%
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $item->classified_at?->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('riwayat.destroy', $item) }}"
                          onsubmit="return confirm('Hapus riwayat ini? Foto dan hasilnya akan hilang permanen.')"
                          class="mt-auto px-4 pb-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $histories->links() }}
        </div>
    @endif
</x-panel-layout>