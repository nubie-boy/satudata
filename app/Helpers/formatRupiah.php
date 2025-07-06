<?php

if (!function_exists('format_rupiah')) {

    function format_rupiah($angka) {
        // // Pastikan angka dalam format float
        // $angka = (float) $angka;
    
        // // Pisahkan bagian bulat dan desimal
        // $parts = explode('.', number_format($angka, 10, '.', ''));
    
        // // Format bagian bulat ke format ribuan Indonesia
        // $rupiah = number_format($parts[0], 0, ',', '.');
    
        // // Ambil desimal tanpa trailing zero
        // $desimal = rtrim($parts[1], '0');
    
        // // Gabungkan jika masih ada desimal yang tersisa
        // return $desimal !== '' ? $rupiah . ',' . $desimal : $rupiah;

        return number_format((float)$angka, 3, ',', '.');
    }    
}
