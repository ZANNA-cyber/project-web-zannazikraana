<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-xl text-gray-850 dark:text-white">
                🎬 Pemesanan Tiket & Review: {{ $movie->title }}
            </h2>
            <span class="text-xs bg-pink-100 text-pink-700 px-3 py-1 rounded-full font-bold">
                Role Anda: {{ strtoupper(auth()->user()->role) }}
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-pink-50/20 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-2xl font-bold shadow-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-pink-100 dark:border-gray-800 shadow-sm flex flex-col items-center text-center">
                    <img src="{{ $movie->poster ?? 'https://via.placeholder.com/500x750?text=No+Poster' }}" class="w-44 h-64 object-cover rounded-2xl shadow-md mb-4">
                    <span class="bg-pink-100 text-pink-800 text-xs font-bold px-3 py-1 rounded-full">{{ $movie->genre }}</span>
                    <h3 class="font-black text-2xl text-gray-900 dark:text-white mt-3">{{ $movie->title }}</h3>
                    <p class="text-xs text-gray-400 mt-1">🕒 Jam Tayang: <span class="font-bold text-gray-700 dark:text-gray-300">{{ $movie->show_time ?? '19:00 WIB' }}</span></p>
                    <p class="text-pink-600 dark:text-pink-400 font-black text-xl mt-2">Rp {{ number_format($movie->price ?? 35000, 0, ',', '.') }} / Tiket</p>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-3 text-justify px-2 leading-relaxed">{{ $movie->synopsis }}</p>
                </div>

                <div class="md:col-span-2 bg-white dark:bg-gray-900 p-6 rounded-3xl border border-pink-100 dark:border-gray-800 shadow-sm space-y-6">
                    <div>
                        <h3 class="font-extrabold text-lg text-gray-900 dark:text-white flex items-center gap-2">💺 Denah & Pemilihan Kursi Studio CinePaws</h3>
                        <p class="text-xs text-gray-400">Silakan klik salah satu kode kursi kotak pink di bawah ini, Kak:</p>
                    </div>

                    <div class="space-y-4">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 text-center text-xs font-bold py-2 text-gray-600 dark:text-gray-300 rounded-xl tracking-widest shadow-inner">
                            🎬 LAYAR BIOSKOP UTAMA (SCREEN)
                        </div>
                        
                        <div class="grid grid-cols-5 gap-3 pt-1">
                            @foreach(['A1','A2','A3','A4','A5','B1','B2','B3','B4','B5'] as $seat)
                                <button type="button" onclick="selectSeat('{{ $seat }}')" id="btn-{{ $seat }}" class="seat-btn bg-pink-50 hover:bg-pink-500 hover:text-white border border-pink-100 dark:border-gray-700 py-3 rounded-xl font-mono text-sm font-bold text-pink-600 transition shadow-sm">
                                    {{ $seat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <form action="{{ route('reviews.store') }}" method="POST" class="border-t border-gray-100 dark:border-gray-800 pt-6 space-y-4">
                        @csrf
                        <input type="hidden" name="movie_id" value="{{ $movie->id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">KODE KURSI TERPILIH</label>
                                <input type="text" name="seat_number" id="selected_seat" readonly placeholder="Klik salah satu kursi di atas..." class="w-full rounded-xl border-pink-200 dark:border-gray-700 bg-pink-50/30 font-mono font-bold text-pink-600 focus:ring-pink-450" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">JUMLAH TIKET YANG DIBELI (1-5)</label>
                                <input type="number" name="quantity" id="quantity" min="1" max="5" value="1" oninput="calculateTotal({{ $movie->price ?? 35000 }})" class="w-full rounded-xl border-pink-200 dark:border-gray-700 dark:bg-gray-800 text-gray-900 dark:text-white font-bold focus:ring-pink-450" required>
                            </div>
                        </div>

                        <div class="bg-pink-50/50 dark:bg-gray-950 p-4 rounded-2xl flex flex-col sm:flex-row justify-between items-center gap-4 border border-pink-100 dark:border-gray-800">
                            <div>
                                <span class="text-xs text-gray-400 block font-medium">Total Pembayaran Anda:</span>
                                <span id="total_display" class="text-2xl font-black text-pink-600 dark:text-pink-400">Rp {{ number_format($movie->price ?? 35000, 0, ',', '.') }}</span>
                            </div>
                            
                            @if(auth()->user()->role === 'user')
                                <button type="submit" class="w-full sm:w-auto bg-pink-500 hover:bg-pink-600 text-white font-black px-8 py-3.5 rounded-xl shadow-md transition transform active:scale-95">
                                    Konfirmasi & Beli Tiket Sekarang 💳
                                </button>
                            @else
                                <div class="text-center">
                                    <button type="button" disabled class="bg-gray-300 dark:bg-gray-800 text-gray-500 font-bold px-6 py-3 rounded-xl cursor-not-allowed text-xs">
                                        ❌ Akun Admin Ditolak Membeli Tiket
                                    </button>
                                    <p class="text-[10px] text-red-500 mt-1 italic font-medium">*Silakan logout lalu login dengan akun Pembeli biasa!</p>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-pink-100 dark:border-gray-800 shadow-sm">
                <h3 class="font-extrabold text-lg text-gray-900 dark:text-white mb-4 flex items-center gap-2">💬 Komentar & Review Penonton Film Ini</h3>
                
                <div class="space-y-4">
                    @forelse(\App\Models\Review::with('user')->where('movie_id', $movie->id)->whereNotNull('rating')->latest()->get() as $rev)
                        <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 bg-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($rev->user->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-sm text-gray-900 dark:text-white">{{ $rev->user->name }}</span>
                                    <span class="text-[10px] bg-pink-100 text-pink-800 px-2 py-0.5 rounded-md font-mono">Seat: {{ $rev->seat_number }}</span>
                                </div>
                                <div class="text-yellow-400 text-xs tracking-tighter">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $rev->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-300 italic mt-2 pl-9">
                                "{{ $rev->comment }}"
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-6 italic">Belum ada review untuk film ini. Jadilah penonton pertama yang memberikan ulasan! 🍿</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        function selectSeat(seatCode) {
            document.getElementById('selected_seat').value = seatCode;
            
            document.querySelectorAll('.seat-btn').forEach(btn => {
                btn.classList.remove('bg-pink-500', 'text-white');
                btn.classList.add('bg-pink-50', 'text-pink-600');
            });
            
            const activeBtn = document.getElementById('btn-' + seatCode);
            activeBtn.classList.remove('bg-pink-50', 'text-pink-600');
            activeBtn.classList.add('bg-pink-500', 'text-white');
        }

        function calculateTotal(price) {
            let qty = document.getElementById('quantity').value;
            if (qty < 1) { qty = 1; document.getElementById('quantity').value = 1; }
            if (qty > 5) { qty = 5; document.getElementById('quantity').value = 5; }
            
            let total = price * qty;
            document.getElementById('total_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
</x-app-layout>