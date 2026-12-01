<?php

return [
    'doctor_share_percent' => 30,

    'plans' => [
        'monthly' => [
            'name' => 'Premium Bulanan',
            'days' => 30,
            'amount' => 49000,
            'description' => 'Cocok untuk konsultasi kesehatan rutin dalam satu bulan.',
        ],
        'quarterly' => [
            'name' => 'Premium 3 Bulan',
            'days' => 90,
            'amount' => 129000,
            'description' => 'Lebih hemat untuk pendampingan kesehatan berkelanjutan.',
            'recommended' => true,
        ],
        'yearly' => [
            'name' => 'Premium Tahunan',
            'days' => 365,
            'amount' => 399000,
            'description' => 'Akses paling lengkap untuk kebutuhan keluarga sepanjang tahun.',
        ],
    ],
];
