<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan Data Lama Biar Gak Tabrakan
        \Schema::disableForeignKeyConstraints();
        User::truncate();
        Movie::truncate();
        \Schema::enableForeignKeyConstraints();

        // 2. Akun Admin Bioskop
        User::create([
            'name' => 'Admin PawsTix 🐾',
            'email' => 'admin@pawstix.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 3. Akun User/Pembeli Biasa
        User::create([
            'name' => 'Zanna ✨',
            'email' => 'zannazikraana@gmail.com', // Sesuai dengan email di screenshot login kamu
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 4. Data Film Lengkap Dengan Harga & Jam Tayang
        Movie::create([
            'title' => 'Inception',
            'genre' => 'Sci-Fi',
            'price' => 35000,
            'show_time' => '14:30 WIB',
            'synopsis' => 'Seorang pencuri yang mencuri rahasia perusahaan melalui penggunaan teknologi berbagi mimpi.',
            'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSHNeeR0apUAjeN32qqGAOWnUl6MHkOSvOL8KvZMdZPQA&s=10'
        ]);

        Movie::create([
            'title' => 'The Dark Knight',
            'genre' => 'Action',
            'price' => 40000,
            'show_time' => '19:00 WIB',
            'synopsis' => 'Ketika ancaman yang dikenal sebagai Joker mengacaukan Gotham, Batman harus menerima salah satu tes terbesar.',
            'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3PhCcXO0pyxx4bXbkEJbCmPNQNj7nmFjdN1gPy0JCsw&s=10'
        ]);

        Movie::create([
            'title' => 'Interstellar',
            'genre' => 'Sci-Fi',
            'price' => 35000,
            'show_time' => '16:00 WIB',
            'synopsis' => 'Sekelompok penjelajah melakukan perjalanan melalui lubang cacing di luar angkasa.',
            'poster' => 'https://m.media-amazon.com/images/M/MV5BYzdjMDAxZGItMjI2My00ODA1LTlkNzItOWFjMDU5ZDJlYWY3XkEyXkFqcGc@._V1_.jpg'
        ]);

        Movie::create([
            'title' => 'Spirited Away',
            'genre' => 'Animation',
            'price' => 30000,
            'show_time' => '13:00 WIB',
            'synopsis' => 'Selama pindah ke lingkungan baru, seorang gadis berusia 10 tahun mengembara ke dunia para dewa.',
            'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSINJHZKscWPPgIL0sTcPF6pnqcLODb2g1jLHgS_qmfOw&s=10'
        ]);
    }
}