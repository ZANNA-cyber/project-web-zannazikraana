<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        // Mengambil semua data film dari database
        $movies = Movie::all();
        
        // Memanggil dashboard utama katalog film user
        return view('dashboard', compact('movies'));
    }

    public function show($id)
    {
        $movie = Movie::findOrFail($id);
        
        // Mengarahkan ke halaman detail pemesanan tiket user
        return view('movies.show', compact('movie'));
    }

    public function store(Request $request)
    {
        // 1. Validasi ketat seluruh input data dari form web
        $request->validate([
            'title'     => 'required|string|max:255',
            'genre'     => 'required|string|max:255',
            'price'     => 'required|integer',
            'show_time' => 'required|string|max:255',
            'synopsis'  => 'required|string',
            'poster'    => 'required|string',
        ]);

        // 2. Dipetakan satu per satu agar masuk ke database secara aman dan presisi
        Movie::create([
            'title'     => $request->title,
            'genre'     => $request->genre,
            'price'     => $request->price,
            'show_time' => $request->show_time,
            'synopsis'  => $request->synopsis,
            'poster'    => $request->poster,
        ]);

        // 🔥 REDIRECT LANGSUNG KE DASHBOARD ADMIN AGAR DATA TER-REFRESH SEMPURNA
        return redirect('admin/dashboard')->with('success', 'Film baru berhasil ditayangkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'genre'     => 'required|string|max:255',
            'price'     => 'required|integer',
            'show_time' => 'required|string|max:255',
            'synopsis'  => 'required|string',
            'poster'    => 'required|string',
        ]);

        $movie = Movie::findOrFail($id);
        
        $movie->update([
            'title'     => $request->title,
            'genre'     => $request->genre,
            'price'     => $request->price,
            'show_time' => $request->show_time,
            'synopsis'  => $request->synopsis,
            'poster'    => $request->poster,
        ]);

        return redirect('admin/dashboard')->with('success', 'Data film berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();

        return redirect('admin/dashboard')->with('success', 'Film berhasil dihapus dari daftar tayang!');
    }
}