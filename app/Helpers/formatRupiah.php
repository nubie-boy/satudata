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
        
        // Ubah ke float atau double
        $angka = (float) $angka;

        // Pecah ke bagian bulat dan desimal dengan sprintf agar tidak salah pembulatan
        $formatted = number_format($angka, 2, ',', '.');

        // Hapus ,00 jika tidak ada desimal sebenarnya
        if (fmod($angka, 1) == 0.0) {
            $formatted = number_format($angka, 0, ',', '.');
        }

        return $formatted;

    }    
    // return number_format((float)$angka, 3, ',', '.');
}
