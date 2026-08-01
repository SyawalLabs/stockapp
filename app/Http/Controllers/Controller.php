<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Ubah nilai uang berformat Rupiah ("Rp. 1.000.000,00" / "1.000.000,00")
     * menjadi angka murni (1000000).
     *
     * @param mixed $value
     * @return float
     */
    protected function parseRupiah($value)
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        $string = (string) $value;

        // Hapus simbol "Rp", spasi, dan karakter selain angka, koma, titik, minus
        $cleaned = preg_replace('/[^0-9,.\-]/', '', $string);

        if (strpos($cleaned, ',') !== false) {
            // Format Indonesia: titik = pemisah ribuan, koma = desimal
            $cleaned = str_replace('.', '', $cleaned);
            $cleaned = str_replace(',', '.', $cleaned);
        } else {
            // Tanpa desimal: titik hanya sebagai pemisah ribuan
            $cleaned = str_replace('.', '', $cleaned);
        }

        return (float) $cleaned;
    }
}

