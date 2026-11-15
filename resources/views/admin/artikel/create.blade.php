<x-panel-layout title="Artikel Edukasi">
    @include('admin.artikel._form', [
        'article' => null,
        'action' => route('admin.artikel.store'),
        'formTitle' => 'Tambah Artikel Edukasi'
    ])
</x-panel-layout>
