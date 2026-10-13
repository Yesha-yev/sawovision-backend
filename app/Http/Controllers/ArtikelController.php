<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $articles = Article::latest()->paginate(9);

        return view('artikel.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        return view('artikel.show', compact('article'));
    }
}