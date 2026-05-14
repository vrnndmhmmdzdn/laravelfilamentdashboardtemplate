<?php

namespace App\Services;

class ModuleService
{
    public static function getAppVersion(): string
    {
        return '1.14.0';
    }

    public static function getAppNameWithVersion(): string
    {
        return config('app.name') . ' v' . self::getAppVersion();
    }

    public static function getModules()
    {
        return [
            [
                'name' => 'Booking Futsal',
                'description' => 'Sistem pemesanan lapangan futsal dengan kalender booking yang canggih',
                'status' => 'active',
                'icon' => 'heroicon-o-calendar-days',
                'route' => '/admin/bookings'
            ],
            [
                'name' => 'Cari Guru Les',
                'description' => 'Platform pencarian dan pemesanan guru les privat untuk berbagai mata pelajaran',
                'status' => 'active',
                'icon' => 'heroicon-o-academic-cap',
                'route' => '/admin/guru-les'
            ],
            [
                'name' => 'Cari Kosan',
                'description' => 'Sistem pencarian kos-kosan dengan filter lokasi dan peta lokasi',
                'status' => 'active',
                'icon' => 'heroicon-o-building-office-2',
                'route' => '/admin/kosans'
            ],
            [
                'name' => 'Blog',
                'description' => 'Sistem manajemen konten blog dengan fitur posting dan berbagai tampilan blog',
                'status' => 'active',
                'icon' => 'heroicon-o-document-text',
                'route' => '/admin/posts'
            ],
            [
                'name' => 'Maps',
                'description' => 'Peta interaktif dengan beberapa fitur seperti marker, cluster, heatmap dan sistem routing lokasi',
                'status' => 'active',
                'icon' => 'heroicon-o-map',
                'route' => '/admin/locations'
            ],
            [
                'name' => 'Tutorial',
                'description' => 'Sistem pembelajaran online dengan video tutorial (embed youtube)',
                'status' => 'active',
                'icon' => 'heroicon-o-play-circle',
                'route' => '/admin/tutorials'
            ],
            [
                'name' => 'Membership Gym',
                'description' => 'Sistem manajemen membership gym dengan fitur Scan QR Code untuk mencatat kehadiran',
                'status' => 'active',
                'icon' => 'heroicon-o-user-group',
                'route' => '/admin/members'
            ],
            [
                'name' => 'Restaurant',
                'description' => 'Sistem manajemen restoran dengan fitur menu, pesanan, dan tabel kitchen',
                'status' => 'active',
                'icon' => 'heroicon-o-cake',
                'route' => '/admin/restaurant'
            ],
            [
                'name' => 'Point of Sale',
                'description' => 'Sistem point of sale (POS) untuk transaksi penjualan',
                'status' => 'active',
                'icon' => 'heroicon-o-banknotes',
                'route' => '/admin/pos'
            ],
            [
                'name' => 'Midtrans',
                'description' => 'Integrasi midtrans, cukup copy paste code.',
                'status' => 'active',
                'icon' => 'heroicon-o-question-mark-circle',
                'route' => '/admin/midtrans-demo'
            ],
            [
                'name' => 'Tryout Online',
                'description' => 'Sistem tryout online dengan fitur soal, timer, dan perhitungan skor',
                'status' => 'active',
                'icon' => 'heroicon-o-question-mark-circle',
                'route' => '/admin/tryouts'
            ],
            [
                'name' => 'Xendit',
                'description' => 'Integrasi xendit, cukup copy paste code.',
                'status' => 'active',
                'icon' => 'heroicon-o-credit-card',
                'route' => '/admin/xendit-demo'
            ],
            [
                'name' => 'Dynamic Form',
                'description' => 'Form builder dinamis seperti Google Form dengan drag & drop menggunakan SurveyJS',
                'status' => 'active',
                'icon' => 'heroicon-o-document-text',
                'route' => '/admin/forms'
            ],
            [
                'name' => 'Undangan Digital',
                'description' => 'Sistem undangan digital untuk pernikahan dengan RSVP dan galeri foto',
                'status' => 'active',
                'icon' => 'heroicon-o-heart',
                'route' => '/admin/invitations'
            ],
            [
                'name' => 'Donation',
                'description' => 'Sistem donasi online dengan kampanye, checkout, dan pelacakan status pembayaran',
                'status' => 'active',
                'icon' => 'heroicon-o-gift',
                'route' => '/admin/donation-campaigns'
            ],
            [
                'name' => 'Audit Log',
                'description' => 'Monitoring aktivitas pengguna dan perubahan data pada sistem',
                'status' => 'active',
                'icon' => 'heroicon-o-clipboard-document-list',
                'route' => '/admin/audit-logs'
            ],
            [
                'name' => 'Forum',
                'description' => 'Sistem forum diskusi dengan fitur pertanyaan, komentar, dan manajemen thread',
                'status' => 'active',
                'icon' => 'heroicon-o-chat-bubble-left-right',
                'route' => '/admin/forum'
            ],
            [
                'name' => 'Media Asset',
                'description' => 'Manajemen gallery media internal dengan upload image, folder browser, dan copy URL publik',
                'status' => 'active',
                'icon' => 'heroicon-o-photo',
                'route' => '/admin/media-gallery'
            ],
            [
                'name' => 'Dashboard Builder',
                'description' => 'Builder dashboard visual untuk menyusun chart dan publish report dengan link publik',
                'status' => 'active',
                'icon' => 'heroicon-o-chart-bar-square',
                'route' => '/admin/dashboards'
            ],
        ];
    }
}
