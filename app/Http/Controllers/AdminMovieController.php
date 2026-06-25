<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class AdminMovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->get();
        return view('admin.dashboard', compact('movies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'show_time' => 'required|string',
            'poster' => 'required|url',
            'synopsis' => 'required|string',
        ]);

        Movie::create($request->all());

        return back()->with('success', 'Hore! Film baru berhasil ditayangkan ke bioskop secara live! 🚀');
    }
}