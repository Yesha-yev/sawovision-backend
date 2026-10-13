<x-panel-layout title="Akun Saya">
    <div class="max-w-xl rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#0E3B21] text-xl font-bold text-white">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="truncate text-lg font-semibold text-gray-800">{{ $user->name }}</div>
                <div class="text-sm text-gray-500">&#64;{{ $user->username }}</div>
            </div>
        </div>

        <dl class="mt-6 divide-y divide-gray-100 text-sm">
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-gray-500">Peran</dt>
                <dd class="font-medium text-gray-800">Petani</dd>
            </div>
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-gray-500">Status akun</dt>
                <dd>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-gray-500">Bergabung sejak</dt>
                <dd class="font-medium text-gray-800">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-gray-500">Total klasifikasi</dt>
                <dd class="font-medium text-gray-800">{{ $total }}</dd>
            </div>
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-gray-500">Klasifikasi terakhir</dt>
                <dd class="text-right font-medium text-gray-800">
                    @if ($terakhir)
                        <a href="{{ route('klasifikasi.show', $terakhir) }}" class="text-[#0E3B21] underline">
                            {{ $terakhir->result }}
                        </a>
                        <div class="text-xs font-normal text-gray-400">{{ $terakhir->classified_at?->format('d/m/Y H:i') }}</div>
                    @else
                        -
                    @endif
                </dd>
            </div>
        </dl>

        <p class="mt-4 rounded-xl bg-gray-50 p-3 text-xs text-gray-500">
            Untuk mengubah password atau data akun, hubungi admin.
        </p>
    </div>
</x-panel-layout>