<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Dashboard {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-link-active { background: #f5f3ff; color: #4f46e5; border-right: 4px solid #4f46e5; }
    </style>
</head>
<body class="bg-[#fcfaff] text-gray-900 antialiased flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-72 bg-white border-r border-gray-100 flex flex-col z-50">
        <div class="p-8">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="gradient-text">UMKM</span><span class="text-gray-900">Lokal</span>
            </a>
        </div>
        
        <nav class="flex-grow px-4 space-y-2 overflow-y-auto">
            <div class="text-[10px] font-black uppercase tracking-widest text-gray-400 px-4 mb-4">Menu Utama</div>
            
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl font-bold transition-all {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'text-gray-500 hover:bg-gray-50' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.umkms.index') }}" class="flex items-center px-4 py-3 rounded-xl font-bold transition-all {{ request()->routeIs('admin.umkms.*') ? 'sidebar-link-active' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Manajemen UMKM
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 rounded-xl font-bold transition-all {{ request()->routeIs('admin.categories.*') ? 'sidebar-link-active' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategori
                </a>
            @endif

            @if(Auth::user()->isOwner())
                <a href="{{ route('owner.products.index') }}" class="flex items-center px-4 py-3 rounded-xl font-bold transition-all {{ request()->routeIs('owner.products.*') ? 'sidebar-link-active' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Produk Saya
                </a>
                <a href="{{ route('owner.orders.index') }}" class="flex items-center px-4 py-3 rounded-xl font-bold transition-all {{ request()->routeIs('owner.orders.*') ? 'sidebar-link-active' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Pesanan Masuk
                </a>
            @endif
        </nav>

        <div class="p-6 border-t border-gray-100">
            <div class="flex items-center p-3 bg-gray-50 rounded-2xl mb-4">
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold mr-3">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-2 text-red-500 font-bold hover:bg-red-50 rounded-xl transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto relative">
        <header class="glass sticky top-0 z-40 px-10 py-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-2xl font-extrabold text-gray-900">@yield('header')</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-gray-500">{{ date('l, d F Y') }}</span>
            </div>
        </header>

        <div class="p-10">
            @if(session('success'))
                <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
                    <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
