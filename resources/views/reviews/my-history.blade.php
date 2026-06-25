<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-pink-600">🎟️ Riwayat Pembelian Tiket & Ulasan Saya</h2>
    </x-slot>

    <div class="py-12 bg-pink-50/20 dark:bg-gray-950 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-2xl font-bold shadow-sm text-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @forelse($myTickets as $ticket)
                <div class="bg-white dark:bg-gray-900 rounded-3xl border border-pink-100 dark:border-gray-800 p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <div class="border-r border-dashed border-gray-200 dark:border-gray-700 pr-4 space-y-2 font-mono text-xs">
                        <div class="text-center font-black text-sm text-pink-600 mb-2">🎟️ CinePaws Tix STRUK</div>
                        <p><span class="text-gray-400">FILM:</span> <br><span class="font-bold text-gray-900 dark:text-white text-sm">{{ $ticket->movie->title }}</span></p>
                        <p><span class="text-gray-400">NOMOR KURSI:</span> <span class="bg-pink-100 text-pink-800 px-2 py-0.5 rounded font-bold text-sm">{{ $ticket->seat_number }}</span></p>
                        <p><span class="text-gray-400">JUMLAH:</span> <span class="font-bold text-gray-900 dark:text-white">{{ $ticket->quantity }} Tiket</span></p>
                        <p><span class="text-gray-400">TOTAL BAYAR:</span> <br><span class="font-black text-pink-600 text-sm">Rp {{ number_format($ticket->total_price ?? ($ticket->movie->price * $ticket->quantity), 0, ',', '.') }}</span></p>
                        <div class="pt-2 text-center text-green-600 font-bold bg-green-50 rounded-lg py-1">LUNAS / PAID ✅</div>
                    </div>

                    <div class="md:col-span-2 flex flex-col justify-center space-y-3">
                        <h4 class="font-extrabold text-sm text-gray-900 dark:text-white">💬 Bagikan Review & Rating Setelah Menonton</h4>
                        
                        @if($ticket->rating)
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-2xl border border-gray-100 dark:border-gray-700">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs text-yellow-500 font-bold">Rating Anda: {{ str_repeat('★', $ticket->rating) }}</span>
                                    <span class="text-[10px] text-gray-400">Sudah Diulas</span>
                                </div>
                                <p class="text-xs text-gray-600 dark:text-gray-300 italic">"{{ $ticket->comment }}"</p>
                            </div>
                        @else
                            <form action="{{ route('reviews.submit_review', $ticket->id) }}" method="POST" class="space-y-3 text-xs">
                                @csrf
                                <div>
                                    <label class="block text-gray-400 font-bold mb-1">Berikan Rating Bintang (1-5)</label>
                                    <select name="rating" class="w-full rounded-xl border-pink-200 dark:bg-gray-800 dark:text-white font-bold" required>
                                        <option value="5">⭐⭐⭐⭐⭐ (5 - Sempurna Seru Banget)</option>
                                        <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
                                        <option value="3">⭐⭐⭐ (3 - Lumayan)</option>
                                        <option value="2">⭐⭐ (2 - Kurang Sreg)</option>
                                        <option value="1">⭐ (1 - Jelek)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 font-bold mb-1">Komentar Ulasan Jujur Anda</label>
                                    <textarea name="comment" rows="2" placeholder="Tulis pendapatmu tentang film ini, Kak..." class="w-full rounded-xl border-pink-200 dark:bg-gray-800 dark:text-white" required></textarea>
                                </div>
                                <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white font-bold px-4 py-2 rounded-xl transition">Kirim Ulasan Film 🚀</button>
                            </form>
                        @endif
                    </div>

                </div>
            @empty
                <div class="bg-white dark:bg-gray-900 p-8 rounded-3xl border border-pink-100 text-center text-gray-400 italic text-sm">
                    Kamu belum pernah memesan tiket bioskop. Yuk, cari film serumu di Beranda! 🍿
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>