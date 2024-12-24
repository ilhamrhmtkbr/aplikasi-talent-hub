<?php

namespace ilhamrhmtkbr\App\Helper\Components;

class GenerateBreadcrumbHelper
{
    public static function getComponent(): string
    {
        $path = $_SERVER['REQUEST_URI'];
        $path = trim($path, '/'); // Hapus '/' di awal dan akhir
        $segments = explode('/', $path); // Pisah berdasarkan '/'

        $elements = [];
        foreach ($segments as $segment) {
            if (strpos($segment, '?') !== false) {
                $frag = explode('?', $segment);
                $elements[] = $frag[0]; // Ambil segmen sebelum '?'
            } else {
                $elements[] = $segment;
            }
        }

        $breadcrumb = '<div class="breadcrumb">';
        $url = '/';

        foreach ($elements as $index => $element) {
            $url .= $element . '/'; // Tambahkan segmen ke URL

            if ($index === count($elements) - 1) {
                // Elemen terakhir (aktif)
                $breadcrumb .= '<div class="breadcrumb-item active">' . $element . '</div>';
            } else {
                // Elemen breadcrumb dengan link
                $breadcrumb .= '<a class="breadcrumb-item" href="' . rtrim($url, '/') . '">' . $element . '</a><span>&#10095;</span>';
            }
        }
        $breadcrumb .= '</div>';

        return $breadcrumb;
    }
}
