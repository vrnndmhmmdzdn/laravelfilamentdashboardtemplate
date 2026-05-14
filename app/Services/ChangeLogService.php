<?php

namespace App\Services;

class ChangeLogService
{
    public static function getData(): array
    {
        return [
            'title' => 'Rilis Source Code',
            'releases' => [
                [
                    'version' => '1.0.0',
                    'date' => '9 Oktober 2025',
                    'notes' => [],
                ],
                [
                    'version' => '1.1.0',
                    'date' => '13 Oktober 2025',
                    'notes' => [],
                ],
                [
                    'version' => '1.2.0',
                    'date' => '17 Oktober 2025',
                    'notes' => [],
                ],
                [
                    'version' => '1.3.0',
                    'date' => '4 November 2025',
                    'notes' => [],
                ],
                [
                    'version' => '1.4.0',
                    'date' => '8 Desember 2025',
                    'notes' => [
                        'Plugin Booking',
                        'Modular Archtecture',
                    ],
                ],
                [
                    'version' => '1.5.0',
                    'date' => '18 Desember 2025',
                    'notes' => [
                        'Plugin integerasi Midtrans',
                        'Fitur progress di Plugin Tutorial (LMS)',
                    ],
                ],
                [
                    'version' => '1.6.0',
                    'date' => '24 Desember 2025',
                    'notes' => [
                        'Plugin Try Out Online (CAT)',
                    ],
                ],
                [
                    'version' => '1.7.0',
                    'date' => '31 Desember 2025',
                    'notes' => [
                        'Plugin integerasi Xendit',
                    ],
                ],
                [
                    'version' => '1.8.0',
                    'date' => '15 Januari 2026',
                    'notes' => [
                        'Plugin Dynamic Form',
                    ],
                ],
                [
                    'version' => '1.9.0',
                    'date' => '10 Februari 2026',
                    'notes' => [
                        'Plugin Undangan Digital/Invitation',
                    ],
                ],
                [
                    'version' => '1.10.0',
                    'date' => '21 Februari 2026',
                    'notes' => [
                        'Plugin Donasi',
                        'Penambahan fitur penerima di plugin Undangan Digital/Invitation',
                    ],
                ],
                [
                    'version' => '1.11.0',
                    'date' => '25 Februari 2026',
                    'notes' => [
                        'Plugin Audit Log',
                    ],
                ],
                [
                    'version' => '1.12.0',
                    'date' => '9 Maret 2026',
                    'notes' => [
                        'Plugin Forum',
                    ],
                ],
                [
                    'version' => '1.13.0',
                    'date' => '26 Maret 2026',
                    'notes' => [
                        'Plugin MediaAsset',
                    ],
                ],
                [
                    'version' => '1.14.0',
                    'date' => '13 April 2026',
                    'notes' => [
                        'Plugin Dashboard Builder',
                    ],
                ],
            ],
        ];
    }
}
