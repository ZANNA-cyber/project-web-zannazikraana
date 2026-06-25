<x-app-layout>
    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <h2 class="text-xl font-black text-gray-800 dark:text-white mb-6 flex items-center gap-2">
                🎬 Sedang Tayang Di Bioskop
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @if(isset($movies) && $movies->count() > 0)
                    @foreach($movies as $movie)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-md transition-all">
                            
                            <div class="relative">
                                <img src="{{ $movie->poster }}" class="w-full h-72 object-cover bg-gray-100" onerror="this.src='https://placehold.co/300x400?text=No+Poster'">
                                <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white font-mono text-xs font-bold px-2.5 py-1 rounded-lg">
                                    {{ $movie->show_time }}
                                </span>
                            </div>
                            
                            <div class="p-5 space-y-3">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-wider text-pink-600 bg-pink-50 px-2 py-0.5 rounded-md">
                                        {{ $movie->genre }}
                                    </span>
                                    <h3 class="font-bold text-gray-900 dark:text-white text-lg mt-1 group-hover:text-pink-600 transition-colors line-clamp-1">
                                        {{ $movie->title }}
                                    </h3>
                                </div>
                                
                                <p class="text-sm text-gray-400 line-clamp-2">
                                    {{ $movie->synopsis }}
                                </p>
                                
                                <div class="pt-2 flex items-center justify-between border-t border-gray-50 dark:border-gray-700">
                                    <span class="text-base font-black text-gray-900 dark:text-white">
                                        Rp {{ number_format($movie->price, 0, ',', '.') }}
                                    </span>
                                    
                                    <a href="{{ url('movies/'.$movie->id) }}" class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition-colors shadow-sm">
                                        Beli Tiket 🎫
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                @else
                    <div class="col-span-full bg-white dark:bg-gray-800 p-12 text-center rounded-2xl border border-gray-100 dark:border-gray-700">
                        <p class="text-sm text-gray-400 font-medium">Maaf, saat ini belum ada film yang dijadwalkan tayang.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>