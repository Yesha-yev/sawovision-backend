<x-panel-layout title="Tambah Artikel">
    @include('admin.artikel._form', ['article' => null, 'action' => route('admin.artikel.store')])
</x-panel-layout>