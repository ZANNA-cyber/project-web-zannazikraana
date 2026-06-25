<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Movie;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // 1. Simpan Transaksi Pembelian Tiket & Kursi
    Public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'seat_number' => 'required|string',
            'quantity' => 'required|numeric|min:1|max:5',
        ]);

        $movie = Movie::findOrFail($request->movie_id);
        $totalPrice = $movie->price * $request->quantity;

        Review::create([
            'user_id' => auth()->id(),
            'movie_id' => $request->movie_id,
            'seat_number' => $request->seat_number,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice, // Pastikan kolom total_price ada di database
        ]);

        return redirect()->route('reviews.my')->with('success', 'Tiket bioskop berhasil dipesan! Silakan cek struk kamu di bawah ini 🍿');
    }

    // 2. Halaman Riwayat Transaksi & Struk Pembeli
    public function myReviews()
    {
        $myTickets = Review::with('movie')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->get();

        return view('reviews.my-history', compact('myTickets'));
    }

    // 3. Submit Ulasan / Review Setelah Nonton
    public function submitReview(Request $request, Review $review)
    {
        $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih sudah memberikan ulasan film! ✨');
    }
}