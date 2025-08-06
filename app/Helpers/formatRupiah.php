<?php

if (!function_exists('format_rupiah')) {

    function format_rupiah($angka) {
        $angka = (float) $angka;

        $formatted = number_format($angka, 2, ',', '.');

        if (fmod($angka, 1) == 0.0) {
            $formatted = number_format($angka, 0, ',', '.');
        }

        return $formatted;

    }
}
