<?php

namespace App\Http\Controllers\Admin;

use App\Support\ArtikelHtml;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $articles = Article::latest()->paginate(10);

        return view('admin.artikel.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $attributes = [
            'title' => $data['title'],
            'content' => $data['content'],
        ];

        if ($request->hasFile('gambar')) {
            $attributes['image_path'] = $request->file('gambar')->store('artikel', 'public');
        }

        Article::create($attributes);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.artikel.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);

        $attributes = [
            'title' => $data['title'],
            'content' => $data['content'],
        ];

        if ($request->hasFile('gambar')) {
            // Ganti gambar: hapus yang lama supaya tidak jadi file yatim
            $this->hapusGambar($article);
            $attributes['image_path'] = $request->file('gambar')->store('artikel', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            $this->hapusGambar($article);
            $attributes['image_path'] = null;
        }

        $article->update($attributes);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->hapusGambar($article);
        $article->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'max:200000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:15360'],
        ]);

        $isi = ArtikelHtml::bersihkan($data['content']);

        if (ArtikelHtml::kosong($isi)) {
            throw ValidationException::withMessages(['content' => 'Isi artikel tidak boleh kosong.']);
        }

        $data['content'] = $isi;

        return $data;
    }

    private function hapusGambar(Article $article): void
    {
        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }
    }
}
