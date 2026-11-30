<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default CF User
    |--------------------------------------------------------------------------
    |
    | Nilai keyakinan pengguna otomatis untuk setiap jawaban yang dipilih.
    |
    */
    'cf_user_default' => 1.0,

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Rentang Tingkat Keyakinan
    |--------------------------------------------------------------------------
    |
    | Struktur rentang tingkat keyakinan dapat ditambahkan di sini setelah
    | tersedia rentang yang tervalidasi tanpa mengubah mesin perhitungan CF.
    | Format setiap item:
    | ['min' => 0.0, 'max' => 1.0, 'label' => 'Nama Tingkat Keyakinan']
    |
    */
    'confidence_levels' => [],

    /*
    |--------------------------------------------------------------------------
    | Metadata Tampilan Kategori VARK
    |--------------------------------------------------------------------------
    */
    'category_meta' => [
        'V' => [
            'icon' => 'bi-eye',
            'color' => 'primary',
            'badge_bg' => '#0d6efd',
        ],
        'A' => [
            'icon' => 'bi-headphones',
            'color' => 'success',
            'badge_bg' => '#198754',
        ],
        'R' => [
            'icon' => 'bi-book',
            'color' => 'warning',
            'badge_bg' => '#fd7e14',
        ],
        'K' => [
            'icon' => 'bi-hand-index-thumb',
            'color' => 'danger',
            'badge_bg' => '#dc3545',
        ],
    ],
];
