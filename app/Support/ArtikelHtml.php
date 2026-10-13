<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;

/**
 * Pembantu untuk isi artikel yang ditulis lewat editor teks kaya (HTML).
 */
class ArtikelHtml
{
 
    public static function bersihkan(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');

        // Cache definisi supaya cepat; kalau folder cache tidak bisa dibuat, jalan tanpa cache
        $folderCache = storage_path('framework/cache/htmlpurifier');
        if (is_dir($folderCache) || @mkdir($folderCache, 0775, true)) {
            $config->set('Cache.SerializerPath', $folderCache);
        } else {
            $config->set('Cache.DefinitionImpl', null);
        }

        $config->set('HTML.Allowed', 'p[class],br,strong,b,em,i,u,s,strike,h2,h3,h4,ul,ol,li[class],blockquote[class],a[href]');
        $config->set('Attr.AllowedClasses', self::kelasDiizinkan());
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('HTML.TargetBlank', true); // link dibuka di tab baru (rel=noopener ditambah otomatis)

        $bersih = (new HTMLPurifier($config))->purify($html);

        // Spasi tak terputus (&nbsp;) dikembalikan ke spasi biasa supaya teks bisa turun baris di layar kecil
        return str_replace("\u{00A0}", ' ', $bersih);
    }

    /** Apakah isi artikel (setelah tag dibuang) benar-benar kosong? */
    public static function kosong(string $html): bool
    {
        $teks = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return (string) preg_replace('/[\s\x{00A0}]+/u', '', $teks) === '';
    }


    public static function tampil(?string $isi): string
    {
        $isi = (string) $isi;

        if ($isi !== strip_tags($isi)) {
            return self::bersihkan($isi);
        }

        $paragraf = preg_split('/\R{2,}/u', trim($isi)) ?: [];
        $hasil = '';

        foreach ($paragraf as $p) {
            $p = trim($p);
            if ($p !== '') {
                $hasil .= '<p>'.nl2br(htmlspecialchars($p, ENT_QUOTES, 'UTF-8'), false).'</p>';
            }
        }

        return $hasil;
    }

    public static function ringkasan(?string $isi, int $batas = 140): string
    {
        $html = preg_replace('/<\/(p|li|h[1-6]|blockquote)>|<br\s*\/?>/i', ' ', self::tampil($isi));
        $teks = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $teks = trim((string) preg_replace('/[\s\x{00A0}]+/u', ' ', $teks));

        return mb_strimwidth($teks, 0, $batas, '...', 'UTF-8');
    }

    /** @return string[] */
    private static function kelasDiizinkan(): array
    {
        $kelas = ['ql-align-center', 'ql-align-right', 'ql-align-justify'];

        for ($i = 1; $i <= 8; $i++) {
            $kelas[] = "ql-indent-{$i}";
        }

        return $kelas;
    }
}
