<x-panel-layout title="Hasil Klasifikasi">
    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.hasil.index') }}" class="mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / username petani"
               class="flex-1 rounded-full border-0 bg-white px-5 py-2 text-sm shadow-sm focus:ring-2 focus:ring-[#0E3B21]">

        <select name="hasil"
                class="rounded-full border-0 bg-white px-5 py-2 text-sm shadow-sm focus:ring-2 focus:ring-[#0E3B21]">
            <option value="">Semua hasil</option>
            @foreach ($daftarHasil as $nama)
                <option value="{{ $nama }}" @selected(request('hasil') === $nama)>{{ $nama }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button type="submit" class="rounded-full bg-[#0E3B21] px-5 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
                Terapkan
            </button>
            <a href="{{ route('admin.hasil.index') }}" class="rounded-full bg-white px-5 py-2 text-sm font-semibold text-gray-600 shadow-sm hover:shadow-md transition">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3 font-medium">Foto</th>
                    <th class="p-3 font-medium">Petani</th>
                    <th class="p-3 font-medium">Hasil</th>
                    <th class="p-3 font-medium">Keyakinan</th>
                    <th class="p-3 font-medium">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($histories as $item)
                    <tr class="border-t border-gray-100">
                        <td class="p-3">
                            <a href="{{ asset('storage/'.$item->image_path) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/'.$item->image_path) }}" alt="Foto {{ $item->result }}"
                                     loading="lazy" class="h-12 w-12 rounded-lg object-cover bg-gray-100">
                            </a>
                        </td>
                        <td class="p-3">
                            <div class="font-medium text-gray-800">{{ $item->user?->name ?? '-' }}</div>
                            <div class="text-xs text-gray-400">{{ $item->user?->username }}</div>
                        </td>
                        <td class="p-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                         {{ $item->result === 'Healthy' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $item->result }}
                            </span>
                        </td>
                        <td class="p-3">{{ number_format($item->confidence, 1) }}%</td>
                        <td class="p-3 text-gray-500">{{ $item->classified_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Tidak ada data yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $histories->links() }}
    </div>
</x-panel-layout>