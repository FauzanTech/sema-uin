<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Sanitasi HTML dari RichEditor admin (berita, notulensi, halaman) sebelum
 * dirender dengan {!! !!}.
 *
 * Allowlist ketat berbasis DOMDocument (ekstensi bawaan PHP): hanya tag dan
 * atribut di bawah yang dipertahankan; skrip, style, iframe, atribut event
 * (onclick, dll.), dan skema tautan selain http/https/mailto dibuang.
 */
class Html
{
    private const TAG = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'mark', 'small', 'code', 'pre',
        'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote', 'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tr', 'th', 'td', 'span', 'div',
    ];

    private const BUANG_BESERTA_ISI = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'template', 'noscript'];

    private const ATRIBUT = [
        'a' => ['href', 'title'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
        'ol' => ['start'],
    ];

    public static function bersihkan(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $lama = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="__akar">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($lama);

        $akar = $dom->getElementById('__akar') ?? $dom->documentElement;
        self::sapu($akar);

        $hasil = '';
        foreach (iterator_to_array($akar->childNodes) as $anak) {
            $hasil .= $dom->saveHTML($anak);
        }

        return trim($hasil);
    }

    private static function sapu(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $anak) {
            if ($anak->nodeType === XML_COMMENT_NODE || $anak->nodeType === XML_PI_NODE) {
                $node->removeChild($anak);

                continue;
            }

            if (! $anak instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($anak->tagName);

            if (in_array($tag, self::BUANG_BESERTA_ISI, true)) {
                $node->removeChild($anak);

                continue;
            }

            self::sapu($anak);

            if (! in_array($tag, self::TAG, true)) {
                // Tag tak dikenal: buka bungkusnya, pertahankan teks di dalamnya.
                while ($anak->firstChild) {
                    $node->insertBefore($anak->firstChild, $anak);
                }
                $node->removeChild($anak);

                continue;
            }

            $boleh = self::ATRIBUT[$tag] ?? [];
            foreach (iterator_to_array($anak->attributes) as $attr) {
                $nama = strtolower($attr->name);
                if (! in_array($nama, $boleh, true) || ! self::nilaiAman($nama, $attr->value)) {
                    $anak->removeAttribute($attr->name);
                }
            }

            if ($tag === 'a') {
                $anak->setAttribute('rel', 'noopener noreferrer');
                if (preg_match('#^https?://#i', $anak->getAttribute('href')) && ! str_starts_with($anak->getAttribute('href'), url('/'))) {
                    $anak->setAttribute('target', '_blank');
                }
            }

            if ($tag === 'img') {
                $anak->setAttribute('loading', 'lazy');
                $anak->setAttribute('decoding', 'async');
                if (! $anak->hasAttribute('alt')) {
                    $anak->setAttribute('alt', '');
                }
            }
        }
    }

    private static function nilaiAman(string $atribut, string $nilai): bool
    {
        if (! in_array($atribut, ['href', 'src'], true)) {
            return true;
        }

        $nilai = trim(preg_replace('/[\x00-\x20]+/', '', $nilai));

        return (bool) preg_match('#^(https?://|mailto:|/(?!/)|\#)#i', $nilai);
    }
}
