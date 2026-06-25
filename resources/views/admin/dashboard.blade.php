<x-app-layout>
    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 h-fit">
                    <h3 class="text-lg font-black text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        🎬 Tambah Jadwal Film
                    </h3>

                    @if ($errors->any())
                        <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-gray-900 dark:text-red-400 border border-red-200">
                            <strong class="font-bold block mb-1">Gagal Menambahkan Film:</strong>
                            <ul class="list-disc pl-5 space-y-1 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ url('admin/movies') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Judul Film</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Genre</label>
                                <input type="text" name="genre" value="{{ old('genre') }}" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Jam Tayang</label>
                                <input type="text" name="show_time" placeholder="19:00 WIB" value="{{ old('show_time') }}" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Harga Tiket (RP)</label>
                            <input type="number" name="price" placeholder="Contoh: 35000" value="{{ old('price') }}" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Link URL Poster Film</label>
                            <input type="text" name="poster" placeholder="Copy Image Address dari internet" value="{{ old('poster') }}" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-wider">Sinopsis</label>
                            <textarea name="synopsis" rows="3" class="w-full mt-1 p-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm dark:bg-gray-900 dark:text-white" required>{{ old('synopsis') }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-sm py-3 rounded-xl transition-colors shadow-sm mt-2">
                            Tayangkan Film Baru 🚀
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-black text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        🖥️ Monitoring Katalog Film Terpasang
                    </h3>
                    
                    <div class="space-y-3">
                        @forelse($movies as $movie)
                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $movie->poster }}" class="w-12 h-16 object-cover rounded-lg bg-gray-200" onerror="this.src='https://placehold.co/100x150?text=No+Image'">
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-white text-sm">{{ $movie->title }}</h4>
                                        <p class="text-xs text-red-500 font-medium">Harga: Rp {{ number_format($movie->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono font-bold text-gray-500 bg-white px-2 py-1 border rounded-lg">{{ $movie->show_time }}</span>
                                    
                                    <form action="{{ url('admin/movies/'.$movie->id) }}" method="POST" onsubmit="return confirm('Hapus film ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-white bg-red-500 px-3 py-1.5 rounded-lg">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center py-6">Belum ada film yang ditayangkan.</p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>