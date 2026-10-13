<x-panel-layout title="Tambah Akun Petani">
    <form method="POST" action="{{ route('admin.petani.store') }}" class="max-w-xl space-y-5 rounded-2xl bg-white p-5 md:p-6 shadow-sm">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="block w-full mt-1" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" name="username" type="text" class="block w-full mt-1" :value="old('username')" required autocomplete="off" />
            <p class="mt-1 text-xs text-gray-500">Huruf, angka, strip (-) dan garis bawah (_). Dipakai petani untuk login.</p>
            <x-input-error :messages="$errors->get('username')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" class="block w-full mt-1" required autocomplete="new-password" />
            <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block w-full mt-1" required autocomplete="new-password" />
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-full bg-[#0E3B21] px-6 py-2 text-sm font-semibold text-white shadow-md hover:bg-[#145c34] transition">
                Simpan
            </button>
            <a href="{{ route('admin.petani.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</x-panel-layout>