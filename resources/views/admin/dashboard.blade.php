<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        <div class="bg-white p-6 rounded shadow">
            <p class="mb-4">Selamat datang, {{ auth()->user()->name }}.</p>
            <a href="{{ route('admin.petani.index') }}" class="text-blue-600 underline">Kelola Akun Petani</a>
        </div>
    </div>
</x-app-layout>
