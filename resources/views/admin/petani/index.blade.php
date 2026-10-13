<x-panel-layout title="Kelola Akun Petani">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.petani.create') }}"
           class="inline-flex items-center rounded-full bg-[#0E3B21] px-5 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
            + Tambah Akun Petani
        </a>
    </div>
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3 font-medium">Nama</th>
                    <th class="p-3 font-medium">Username</th>
                    <th class="p-3 font-medium">Status</th>
                    <th class="p-3 font-medium">Riwayat</th>
                    <th class="p-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($petani as $item)
                    <tr class="border-t border-gray-100">
                        <td class="p-3 font-medium text-gray-800">{{ $item->name }}</td>
                        <td class="p-3 text-gray-600">{{ $item->username }}</td>
                        <td class="p-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="p-3 text-gray-600">{{ $item->classification_histories_count }}</td>
                        <td class="p-3">
                            {{-- Popup otomatis terbuka lagi kalau validasi password baru gagal --}}
                            <div x-data="{ showPasswordModal: {{ old('petani_id') == $item->id && $errors->has('password') ? 'true' : 'false' }} }"
                                 class="flex flex-wrap items-center gap-3">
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
                                <div x-show="showPasswordModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
                                    <div class="bg-white rounded-2xl shadow max-w-sm w-full p-6" @click.outside="showPasswordModal = false">
                                        <h3 class="font-semibold mb-4">Ubah Password — {{ $item->username }}</h3>

                                        <form method="POST" action="{{ route('admin.petani.password', $item) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="petani_id" value="{{ $item->id }}">

                                            <x-input-label value="Password Baru" />
                                            <x-text-input name="password" type="password" class="block w-full mt-1 mb-3" required />

                                            <x-input-label value="Konfirmasi Password" />
                                            <x-text-input name="password_confirmation" type="password" class="block w-full mt-1 mb-2" required />

                                            @if (old('petani_id') == $item->id)
                                                <x-input-error :messages="$errors->get('password')" class="mb-2" />
                                            @endif

                                            <div class="flex justify-end gap-2 mt-2">
                                                <button type="button" @click="showPasswordModal = false" class="px-4 py-2 text-gray-600">Batal</button>
                                                <button type="submit" class="px-4 py-2 bg-[#0E3B21] text-white rounded-full">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Belum ada akun petani.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-panel-layout>