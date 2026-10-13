<?php

namespace App\Models;

use App\Support\ArtikelHtml;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'content', 'image_path'];

    public function isiHtml(): string
    {
        return ArtikelHtml::tampil($this->content);
    }

    public function ringkasan(int $batas = 140): string
    {
        return ArtikelHtml::ringkasan($this->content, $batas);
    }
}
