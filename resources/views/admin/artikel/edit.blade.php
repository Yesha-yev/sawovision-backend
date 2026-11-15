<x-panel-layout title="Artikel Edukasi">
    @include('admin.artikel._form', [
        'article' => $article,
        'action' => route('admin.artikel.update', $article),
        'formTitle' => 'Ubah Artikel Edukasi'
    ])
</x-panel-layout>
