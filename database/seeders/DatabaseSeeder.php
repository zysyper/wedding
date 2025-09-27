<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\settings;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        settings::create([
            'website_name' => 'Wedding Organizer JeWePe',
            'phone_number1' => '081234567890',
            'logo' => 'default_logo.png',
            'phone_number2' => '021-12345678',
            'email1' => 'info@jewepe.com',
            'email2' => 'admin@jewepe.com',
            'address' => 'Jl. Wedding No. 123, Jakarta Selatan',
            'maps' => 'https://goo.gl/maps/example',
            'facebook_url' => 'https://facebook.com/jewepe',
            'instagram_url' => 'https://instagram.com/jewepe_wedding',
            'youtube_url' => 'https://youtube.com/jewepe',
            'header_bussines_hour' => 'Senin - Sabtu: 08:00 - 17:00',
            'time_bussines_hour' => "Senin - Jumat: 08:00 - 17:00\nSabtu: 08:00 - 15:00\nMinggu: Tutup",
        ]);
    }
}
