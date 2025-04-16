<?php

if (!function_exists('format_rupiah')) {

    function format_rupiah($angka) {
        // Format angka ke 10 digit desimal
        $formatted = number_format($angka, 10, '.', '');
        $parts = explode('.', $formatted);

        $rupiah = number_format((float)$parts[0], 0, ',', '.');

        // Bersihkan nol di akhir desimal
        $desimal = rtrim($parts[1], '0');

        // Jika ada desimal (tidak kosong setelah trimming), tampilkan
        if ($desimal !== '') {
            return $rupiah . ',' . $desimal;
        }

        // Jika tidak ada desimal, tampilkan tanpa koma
        return $rupiah;
    }
}
