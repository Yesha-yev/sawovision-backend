<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Klasifikasi Penyakit Buah Sawo</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('klasifikasi.store') }}" enctype="multipart/form-data"
              class="bg-white p-6 rounded shadow">
            @csrf
            <label class="block mb-2 font-medium">Unggah gambar buah sawo</label>
            <input type="file" name="gambar" accept="image/*" required class="block w-full mb-4">
            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                Klasifikasikan
            </button>
        </form>
    </div>
</x-app-layout>
