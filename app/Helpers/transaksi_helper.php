<?php

if (!function_exists('hitung_biaya_admin')) {
    function hitung_biaya_admin($total_harga)
    {
        if ($total_harga <= 20000000) {
            return $total_harga * 0.005;   // 0.5%
        }
        return $total_harga * 0.0075;      // 0.75%
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    function hitung_diskon_kupon($total_harga, $kupon_code)
    {
        $kuponList = [
            'HEMAT' => 0.15,
            'SUPER' => 0.20,
        ];

        $kupon_code = strtoupper(trim($kupon_code));

        if (array_key_exists($kupon_code, $kuponList)) {
            return $total_harga * $kuponList[$kupon_code];
        }

        return 0;
    }
}

if (!function_exists('hitung_cashback')) {
    function hitung_cashback($total_harga)
    {
        if ($total_harga > 10000000) {
            return $total_harga * 0.02;     // 2%
        }
        return 0;
    }
}