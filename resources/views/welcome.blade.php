<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'UMKM Lokal') }} - Premium Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/framer-motion@10.16.4/dist/framer-motion.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-gradient { background: radial-gradient(circle at top right, #eef2ff 0%, #f5f3ff 50%, #faf5ff 100%); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    </style>
</head>
<body class="bg-[#fcfaff] text-gray-900 antialiased">
    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold tracking-tight">
                        <span class="gradient-text">UMKM</span><span class="text-gray-900">Lokal</span>
                    </a>
                </div>
                <div class="flex items-center space-x-8">
                    <a href="{{ route('cart.index') }}" class="relative group p-2 rounded-full hover:bg-indigo-50 transition">
                        <svg class="w-7 h-7 text-gray-700 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="absolute -top-1 -right-1 bg-indigo-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] font-bold shadow-lg ring-2 ring-white">
                            {{ count((array) session('cart')) }}
                        </span>
                    </a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-700 hover:text-indigo-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold text-gray-700 hover:text-indigo-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-bold hover:bg-indigo-700 transition shadow-md hover:shadow-lg">Daftar</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-20 pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-block px-4 py-1.5 mb-6 text-sm font-bold tracking-wider text-indigo-600 uppercase bg-indigo-50 rounded-full">Dukung Produk Lokal</span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 leading-tight mb-8">
                    Temukan Keunikan <br/>
                    <span class="gradient-text">Produk Lokal Terbaik</span>
                </h1>
                <p class="text-xl text-gray-600 mb-12 max-w-2xl mx-auto leading-relaxed">
                    Platform terpercaya untuk menjelajahi dan memiliki produk berkualitas dari UMKM pilihan di seluruh Indonesia.
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto relative group">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" 
                            placeholder="Cari produk, UMKM, atau kategori..." 
                            class="w-full pl-6 pr-32 py-5 rounded-2xl border-none focus:ring-4 focus:ring-indigo-100 shadow-2xl text-lg placeholder-gray-400 glass">
                        <button type="submit" 
                            class="absolute right-2 top-2 bottom-2 bg-indigo-600 text-white px-8 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Cari
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
            <a href="{{ route('home') }}" class="group relative h-40 rounded-3xl overflow-hidden shadow-xl card-hover {{ !request('category') ? 'ring-4 ring-indigo-600' : '' }}">
                <div class="absolute inset-0 bg-indigo-900/40 group-hover:bg-indigo-900/20 transition-colors z-10"></div>
                <div class="absolute inset-0 flex items-center justify-center z-20">
                    <span class="text-white font-bold text-lg">Semua</span>
                </div>
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=400" class="w-full h-full object-cover" alt="Semua">
            </a>
            @foreach($categories as $category)
                @php
                    $catImage = asset('storage/categories/' . $category->slug . '.png');
                    // Fallback if image doesn't exist (e.g. Pertanian)
                    if ($category->slug == 'pertanian') {
                        $catImage = 'https://images.unsplash.com/photo-1500651230702-0e2d8a49d4ad?auto=format&fit=crop&q=80&w=400';
                    }
                @endphp
                <a href="{{ route('home', ['category' => $category->slug]) }}" 
                    class="group relative h-40 rounded-3xl overflow-hidden shadow-xl card-hover {{ request('category') == $category->slug ? 'ring-4 ring-indigo-600' : '' }}">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-colors z-10"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-20">
                        <span class="text-white font-bold text-lg text-center px-4">{{ $category->name }}</span>
                    </div>
                    <img src="{{ $catImage }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                </a>
            @endforeach
        </div>
    </section>

    <!-- Products Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Produk Terbaru</h2>
                <p class="text-gray-500">Koleksi produk terkurasi dari pengrajin lokal.</p>
            </div>
            @if(request('search') || request('category'))
                <a href="{{ route('home') }}" class="text-indigo-600 font-bold hover:text-indigo-700">Hapus Filter &times;</a>
            @endif
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-12 flex items-center shadow-sm">
                <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($products as $product)
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-50 flex flex-col card-hover">
                        <div class="h-64 relative overflow-hidden">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-100 text-gray-400">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-indigo-600 shadow-sm">
                                    {{ $product->umkm->name }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ $product->name }}</h3>
                            <p class="text-gray-500 text-sm mb-6 line-clamp-2 leading-relaxed flex-grow">{{ $product->description }}</p>
                            <div class="flex items-center justify-between mt-auto">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Harga</span>
                                    <span class="text-xl font-extrabold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('cart.add', $product->id) }}" 
                                    class="bg-gray-900 text-white p-3 rounded-2xl hover:bg-indigo-600 transition-all duration-300 shadow-lg hover:shadow-indigo-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-20">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 shadow-inner">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Produk tidak ditemukan</h3>
                <p class="text-gray-500 max-w-sm mx-auto">Kami tidak dapat menemukan produk yang Anda cari. Coba gunakan kata kunci lain.</p>
                <a href="{{ route('home') }}" class="mt-8 inline-block bg-indigo-600 text-white px-8 py-3 rounded-full font-bold hover:bg-indigo-700 transition shadow-lg">Lihat Semua Produk</a>
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold tracking-tight mb-6 block">
                        <span class="gradient-text">UMKM</span><span class="text-gray-900">Lokal</span>
                    </a>
                    <p class="text-gray-500 max-w-sm leading-relaxed">
                        Membangun ekosistem ekonomi lokal yang berkelanjutan dengan menghubungkan pengrajin terbaik dengan pembeli di seluruh negeri.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-6">Tautan Cepat</h4>
                    <ul class="space-y-4 text-gray-500">
                        <li><a href="#" class="hover:text-indigo-600 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Cara Belanja</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-6">Hubungi Kami</h4>
                    <ul class="space-y-4 text-gray-500">
                        <li>support@umkmlokal.id</li>
                        <li>+62 812 3456 7890</li>
                        <li>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-50 pt-10 text-center">
                <p class="text-gray-400 text-sm font-medium">&copy; {{ date('Y') }} UMKM Lokal Premium. Dibuat dengan &hearts; untuk Indonesia.</p>
            </div>
        </div>
    </footer>
</body>
</html>
