<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // 🔥 DAFTARKAN SEMUA KOLOM TERMASUK PRICE, SHOW_TIME, DAN POSTER KAK 🔥
    protected $fillable = ['title', 'genre', 'synopsis', 'price', 'show_time', 'poster'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}