<?php

namespace Database\Seeders;

use App\Models\Contestant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin Indonesia Idol',
            'email'    => 'admin@indonesiaidol.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Contoh voter
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'voter',
            'phone'    => '081234567890',
        ]);

        // Contoh kontestan Indonesia Idol Season 21
        $contestants = [
            [
                'name'      => 'Tiara Andini',
                'origin'    => 'Balikpapan, Kalimantan Timur',
                'age'       => 22,
                'bio'       => 'Tiara adalah penyanyi berbakat dengan suara yang merdu dan penuh emosi. Ia telah mengikuti berbagai kompetisi musik sejak usia dini.',
                'instagram' => '@tiaraandini',
                'vote_count'=> 4520,
                'is_active' => true,
            ],
            [
                'name'      => 'Kevin Julio',
                'origin'    => 'Jakarta',
                'age'       => 20,
                'bio'       => 'Kevin adalah pemuda berbakat yang mampu memukau penonton dengan aksi panggungnya yang energetik dan suara yang powerful.',
                'instagram' => '@kevinjulio',
                'vote_count'=> 3810,
                'is_active' => true,
            ],
            [
                'name'      => 'Ziva Magnolya',
                'origin'    => 'Bandung, Jawa Barat',
                'age'       => 21,
                'bio'       => 'Ziva dikenal dengan kemampuan vokalnya yang luar biasa. Ia bisa membawakan berbagai genre musik dari pop hingga jazz.',
                'instagram' => '@zivamagnolya',
                'vote_count'=> 3200,
                'is_active' => true,
            ],
            [
                'name'      => 'Anggi Marito',
                'origin'    => 'Medan, Sumatera Utara',
                'age'       => 23,
                'bio'       => 'Anggi adalah penyanyi dengan suara khas yang membuatnya berbeda dari kontestan lain. Gaya bernyanyi Anggi sangat ekspresif.',
                'instagram' => '@anggimarito',
                'vote_count'=> 2900,
                'is_active' => true,
            ],
            [
                'name'      => 'Rony Parulian',
                'origin'    => 'Pematangsiantar, Sumatera Utara',
                'age'       => 24,
                'bio'       => 'Rony adalah musisi multi-talenta yang bisa bermain gitar sambil bernyanyi dengan penuh penghayatan.',
                'instagram' => '@ronyparulian',
                'vote_count'=> 2450,
                'is_active' => true,
            ],
            [
                'name'      => 'Lyodra Ginting',
                'origin'    => 'Berastagi, Sumatera Utara',
                'age'       => 19,
                'bio'       => 'Lyodra adalah bintang muda Indonesia Idol dengan suara yang memukau dan penampilan yang menawan di atas panggung.',
                'instagram' => '@lyodraginting',
                'vote_count'=> 5100,
                'is_active' => true,
            ],
        ];

        foreach ($contestants as $data) {
            Contestant::create($data);
        }
    }
}
