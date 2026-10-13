<x-panel-layout title="Ubah Artikel">
    @include('admin.artikel._form', ['article' => $article, 'action' => route('admin.artikel.update', $article)])
</x-panel-layout>