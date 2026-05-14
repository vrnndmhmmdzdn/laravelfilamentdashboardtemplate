<?php

namespace Modules\Invitation\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Invitation\Models\Invitation;
use Modules\Invitation\Models\InvitationGallery;

class InvitationSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('invitations/photos');
        Storage::disk('public')->makeDirectory('invitations/covers');
        Storage::disk('public')->makeDirectory('invitations/music');
        Storage::disk('public')->makeDirectory('invitations/gallery');

        $musicSource = __DIR__ . '/music.mp3';
        $musicPath = 'invitations/music/background.mp3';

        if (File::exists($musicSource)) {
            Storage::disk('public')->put($musicPath, File::get($musicSource));
        }

        $invitations = [
            [
                'title' => 'Pernikahan Ahmad & Fatimah',
                'groom_name' => 'Ahmad Rizki',
                'bride_name' => 'Fatimah Azzahra',
                'groom_photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face',
                'bride_photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop&crop=face',
                'cover_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1920&h=1080&fit=crop',
                'description' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami. Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.',
                'theme' => 'tema-1',
                'wedding_date' => now()->addDays(30)->setHour(8)->setMinute(0),
                'wedding_time' => now()->setHour(8)->setMinute(0),
                'wedding_end_time' => now()->setHour(10)->setMinute(0),
                'wedding_venue_name' => 'Masjid Al-Ikhlas',
                'wedding_venue_address' => 'Jl. Masjid No. 10, Jakarta Selatan',
                'reception_date' => now()->addDays(30)->setHour(11)->setMinute(0),
                'reception_time' => now()->setHour(11)->setMinute(0),
                'reception_end_time' => now()->setHour(14)->setMinute(0),
                'venue_name' => 'Gedung Balai Kartini',
                'venue_address' => 'Jl. Gatot Subroto Kav. 37, Jakarta Selatan 12950',
                'venue_map_url' => 'https://maps.google.com/?q=-6.2297,106.8295',
                'venue_latitude' => -6.2297,
                'venue_longitude' => 106.8295,
                'dress_code' => 'Formal - Warna Pastel',
                'additional_info' => 'Mohon konfirmasi kehadiran paling lambat H-7 sebelum acara.',
            ],
            [
                'title' => 'The Wedding of Budi & Sarah',
                'groom_name' => 'Budi Santoso',
                'bride_name' => 'Sarah Amelia',
                'groom_photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop&crop=face',
                'bride_photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop&crop=face',
                'cover_image' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=1920&h=1080&fit=crop',
                'description' => 'Together with our families, we joyfully invite you to celebrate our wedding. Your presence would be the greatest gift we could receive.',
                'theme' => 'tema-2',
                'wedding_date' => now()->addDays(45)->setHour(9)->setMinute(0),
                'wedding_time' => now()->setHour(9)->setMinute(0),
                'wedding_end_time' => now()->setHour(10)->setMinute(30),
                'wedding_venue_name' => 'Chapel of Love',
                'wedding_venue_address' => 'Jl. Sudirman No. 50, Jakarta Pusat',
                'reception_date' => now()->addDays(45)->setHour(12)->setMinute(0),
                'reception_time' => now()->setHour(12)->setMinute(0),
                'reception_end_time' => now()->setHour(15)->setMinute(0),
                'venue_name' => 'The Ritz-Carlton Jakarta',
                'venue_address' => 'Jl. DR. Ide Anak Agung Gde Agung Kav. E.1.1 No.1, Jakarta',
                'venue_map_url' => 'https://maps.google.com/?q=-6.2245,106.8138',
                'venue_latitude' => -6.2245,
                'venue_longitude' => 106.8138,
                'dress_code' => 'Black Tie - White & Gold',
                'additional_info' => 'Parking available at basement level. Please bring this invitation.',
            ],
            [
                'title' => 'Pernikahan Dimas & Putri',
                'groom_name' => 'Dimas Prasetyo',
                'bride_name' => 'Putri Handayani',
                'groom_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop&crop=face',
                'bride_photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&h=400&fit=crop&crop=face',
                'cover_image' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=1920&h=1080&fit=crop',
                'description' => 'Dengan mengharap ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri resepsi pernikahan kami.',
                'theme' => 'tema-3',
                'wedding_date' => now()->addDays(60)->setHour(8)->setMinute(30),
                'wedding_time' => now()->setHour(8)->setMinute(30),
                'wedding_end_time' => now()->setHour(10)->setMinute(0),
                'wedding_venue_name' => 'Masjid Istiqlal',
                'wedding_venue_address' => 'Jl. Taman Wijaya Kusuma, Jakarta Pusat',
                'reception_date' => now()->addDays(60)->setHour(11)->setMinute(0),
                'reception_time' => now()->setHour(11)->setMinute(0),
                'reception_end_time' => now()->setHour(14)->setMinute(0),
                'venue_name' => 'Hotel Indonesia Kempinski',
                'venue_address' => 'Jl. M.H. Thamrin No.1, Jakarta Pusat 10310',
                'venue_map_url' => 'https://maps.google.com/?q=-6.1944,106.8229',
                'venue_latitude' => -6.1944,
                'venue_longitude' => 106.8229,
                'dress_code' => 'Formal Batik',
                'additional_info' => 'Tanpa mengurangi rasa hormat, acara ini tidak mengundang anak-anak.',
            ],
            [
                'title' => 'Wedding of Eko & Maya',
                'groom_name' => 'Eko Wijaya',
                'bride_name' => 'Maya Sari',
                'groom_photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop&crop=face',
                'bride_photo' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=400&h=400&fit=crop&crop=face',
                'cover_image' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=1920&h=1080&fit=crop',
                'description' => 'Two hearts, one love. We would be honored to have you celebrate our special day with us.',
                'theme' => 'tema-4',
                'wedding_date' => now()->addDays(75)->setHour(10)->setMinute(0),
                'wedding_time' => now()->setHour(10)->setMinute(0),
                'wedding_end_time' => now()->setHour(11)->setMinute(30),
                'wedding_venue_name' => 'Gereja Katedral Jakarta',
                'wedding_venue_address' => 'Jl. Katedral No.7B, Jakarta Pusat',
                'reception_date' => now()->addDays(75)->setHour(18)->setMinute(0),
                'reception_time' => now()->setHour(18)->setMinute(0),
                'reception_end_time' => now()->setHour(21)->setMinute(0),
                'venue_name' => 'Mulia Hotel Jakarta',
                'venue_address' => 'Jl. Asia Afrika, Senayan, Jakarta Pusat 10270',
                'venue_map_url' => 'https://maps.google.com/?q=-6.2182,106.8035',
                'venue_latitude' => -6.2182,
                'venue_longitude' => 106.8035,
                'dress_code' => 'Cocktail Attire - Navy Blue',
                'additional_info' => 'Dinner reception will be served. Valet parking available.',
            ],
            [
                'title' => 'Pernikahan Fajar & Dewi',
                'groom_name' => 'Fajar Nugroho',
                'bride_name' => 'Dewi Lestari',
                'groom_photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&h=400&fit=crop&crop=face',
                'bride_photo' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?w=400&h=400&fit=crop&crop=face',
                'cover_image' => 'https://images.unsplash.com/photo-1591604466107-ec97de577aff?w=1920&h=1080&fit=crop',
                'description' => 'Assalamualaikum Wr. Wb. Dengan memohon rahmat Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i dalam acara pernikahan kami.',
                'theme' => 'tema-5',
                'wedding_date' => now()->addDays(90)->setHour(8)->setMinute(0),
                'wedding_time' => now()->setHour(8)->setMinute(0),
                'wedding_end_time' => now()->setHour(9)->setMinute(30),
                'wedding_venue_name' => 'Masjid Agung Sunda Kelapa',
                'wedding_venue_address' => 'Jl. Taman Sunda Kelapa, Menteng, Jakarta Pusat',
                'reception_date' => now()->addDays(90)->setHour(10)->setMinute(0),
                'reception_time' => now()->setHour(10)->setMinute(0),
                'reception_end_time' => now()->setHour(13)->setMinute(0),
                'venue_name' => 'Sasana Kriya TMII',
                'venue_address' => 'Taman Mini Indonesia Indah, Jakarta Timur',
                'venue_map_url' => 'https://maps.google.com/?q=-6.3024,106.8951',
                'venue_latitude' => -6.3024,
                'venue_longitude' => 106.8951,
                'dress_code' => 'Kebaya / Batik',
                'additional_info' => 'Parkir tersedia di area TMII. Mohon datang tepat waktu.',
            ],
        ];

        // Gallery images from Unsplash
        $galleryImages = [
            'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1529634597503-139d3726fed5?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=800&h=800&fit=crop',
        ];

        foreach ($invitations as $index => $data) {
            // Download and save photos
            $groomPhotoPath = $this->downloadImage($data['groom_photo'], 'invitations/photos', 'groom_' . ($index + 1));
            $bridePhotoPath = $this->downloadImage($data['bride_photo'], 'invitations/photos', 'bride_' . ($index + 1));
            $coverImagePath = $this->downloadImage($data['cover_image'], 'invitations/covers', 'cover_' . ($index + 1));

            $invitation = Invitation::create([
                'slug' => Str::slug($data['title'] . '-' . Str::random(6)),
                'title' => $data['title'],
                'groom_name' => $data['groom_name'],
                'bride_name' => $data['bride_name'],
                'groom_photo' => $groomPhotoPath,
                'bride_photo' => $bridePhotoPath,
                'cover_image' => $coverImagePath,
                'description' => $data['description'],
                'theme' => $data['theme'],
                'wedding_date' => $data['wedding_date'],
                'wedding_time' => $data['wedding_time'],
                'wedding_end_time' => $data['wedding_end_time'],
                'wedding_venue_name' => $data['wedding_venue_name'],
                'wedding_venue_address' => $data['wedding_venue_address'],
                'reception_date' => $data['reception_date'],
                'reception_time' => $data['reception_time'],
                'reception_end_time' => $data['reception_end_time'],
                'venue_name' => $data['venue_name'],
                'venue_address' => $data['venue_address'],
                'venue_map_url' => $data['venue_map_url'],
                'venue_latitude' => $data['venue_latitude'],
                'venue_longitude' => $data['venue_longitude'],
                'dress_code' => $data['dress_code'],
                'additional_info' => $data['additional_info'],
                'background_music' => File::exists($musicSource) ? $musicPath : null,
                'is_active' => true,
                'enable_rsvp' => true,
                'enable_gallery' => true,
                'enable_music' => true,
                'rsvp_deadline' => $data['reception_date']->copy()->subDays(7),
                'view_count' => rand(50, 500),
                'rsvp_count' => 0,
            ]);

            $selectedGalleries = array_slice($galleryImages, 0, rand(3, 6));
            foreach ($selectedGalleries as $galleryIndex => $galleryUrl) {
                $galleryPath = $this->downloadImage($galleryUrl, 'invitations/gallery', 'gallery_' . $invitation->id . '_' . ($galleryIndex + 1));

                if ($galleryPath) {
                    InvitationGallery::create([
                        'invitation_id' => $invitation->id,
                        'image_path' => $galleryPath,
                        'caption' => 'Momen bahagia ' . ($galleryIndex + 1),
                        'sort_order' => $galleryIndex + 1,
                    ]);
                }
            }
        }

        $this->command->info('Invitations seeded successfully!');
    }

    private function downloadImage(string $url, string $directory, string $filename): ?string
    {
        try {
            $contents = @file_get_contents($url);

            if ($contents === false) {
                return null;
            }

            $extension = 'jpg';
            $path = $directory . '/' . $filename . '.' . $extension;

            Storage::disk('public')->put($path, $contents);

            return $path;
        } catch (\Exception $e) {
            return null;
        }
    }
}
