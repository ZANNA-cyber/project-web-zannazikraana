<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinePaws Tix 🐾 - Aplikasi Tiket Bioskop Imut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-tr from-pink-100 via-white to-pink-50 min-h-screen flex flex-col justify-between antialiased">

    <nav class="max-w-7xl mx-auto w-full px-6 py-4 flex justify-between items-center">
        <div class="font-black text-2xl text-pink-600 tracking-tight flex items-center gap-2">
            🐾 CinePaws Tix
        </div>
        <div class="flex gap-4">
            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-pink-600 transition">
                Masuk (Login)
            </a>
            <a href="{{ route('register') }}" class="text-sm bg-pink-500 hover:bg-pink-600 text-white font-bold px-4 py-2 rounded-xl shadow-sm transition">
                Daftar Akun 🚀
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto text-center px-6 py-12 flex flex-col items-center justify-center flex-1 space-y-6">
        <span class="bg-pink-100 text-pink-700 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-inner">
            🍿 Tugas UAS Aplikasi Tiket Bioskop & Review Terintegrasi
        </span>
        <h1 class="text-4xl md:text-6xl font-black text-gray-900 tracking-tight leading-none">
            Pesan Tiket Bioskop <br>
            <span class="text-pink-500">Mudah, Cepat & Interaktif</span> 🐾
        </h1>
        <p class="text-gray-500 max-w-xl text-sm md:text-base leading-relaxed">
            Selamat datang di CinePaws Tix! Nikmati kemudahan memesan kursi studio bioskop favoritmu secara real-time dan bagikan review serumu langsung setelah menonton!
        </p>
        <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center w-full sm:w-auto">
            <a href="{{ route('login') }}" class="bg-pink-500 hover:bg-pink-600 text-white font-extrabold px-8 py-3.5 rounded-2xl shadow-lg transition transform active:scale-95 text-center">
                Mulai Pesan Tiket Sekarang 🎟️
            </a>
        </div>
    </main>

    <footer class="text-center py-6 text-xs text-gray-400 border-t border-pink-100 bg-white/50">
        &copy; 2026 CinePaws Tix Bioskop 🐾 - Hak Cipta Dilindungi Aplikasi UAS.
    </footer>

</body>
</html>