<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Akun Petani</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <table class="w-full bg-white rounded shadow text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Username</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Riwayat</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($petani as $item)
                    <tr class="border-t">
                        <td class="p-3">{{ $item->name }}</td>
                        <td class="p-3">{{ $item->username }}</td>
                        <td class="p-3">
                            <span class="{{ $item->is_active ? 'text-green-700' : 'text-gray-400' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="p-3">{{ $item->classification_histories_count }}</td>
                        <td class="p-3">
                            <div x-data="{ showPasswordModal: false }" class="flex items-center gap-3">
                                <button type="button" @click="showPasswordModal = true" class="text-blue-600 underline text-sm">
                                    Ubah Password
                                </button>

                                <form method="POST" action="{{ route('admin.petani.toggle-active', $item) }}"
                                      onsubmit="return confirm('{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $item->username }}?')">
                                    @csrf
                                    @method('PATCH')
                                    @if ($item->is_active)
                                        <button type="submit" class="text-yellow-700 underline text-sm">Nonaktifkan</button>
                                    @else
                                        <button type="submit" class="text-green-700 underline text-sm">Aktifkan</button>
                                    @endif
                                </form>

                                {{-- Popup ubah password --}}
                                <div x-show="showPasswordModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                                    <div class="bg-white rounded shadow max-w-sm w-full p-6" @click.outside="showPasswordModal = false">
                                        <h3 class="font-semibold mb-4">Ubah Password — {{ $item->username }}</h3>
                                        <form method="POST" action="{{ route('admin.petani.password', $item) }}">
                                            @csrf
                                            @method('PUT')
                                            <x-input-label value="Password Baru" />
                                            <x-text-input name="password" type="password" class="block w-full mt-1 mb-3" required />
                                            <x-input-label value="Konfirmasi Password" />
                                            <x-text-input name="password_confirmation" type="password" class="block w-full mt-1 mb-4" required />
                                            <div class="flex justify-end gap-2">
                                                <button type="button" @click="showPasswordModal = false" class="px-4 py-2 text-gray-600">Batal</button>
                                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
