@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('header', 'Ringkasan Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    @if(Auth::user()->isAdmin())
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Total UMKM</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_umkm'] }}</h3>
            <div class="mt-4 flex items-center text-xs font-bold text-indigo-600">
                <span>{{ $stats['pending_umkm'] }} Menunggu Persetujuan</span>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Total Produk</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_products'] }}</h3>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Total Pesanan</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_orders'] }}</h3>
        </div>
    @elseif(Auth::user()->isOwner())
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Produk Saya</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_products'] }}</h3>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Pesanan Masuk</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_orders'] }}</h3>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 card-hover lg:col-span-2">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Total Pendapatan</p>
            <h3 class="text-4xl font-black text-indigo-600">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white p-10 rounded-[2rem] shadow-xl border border-gray-50">
            <h3 class="text-2xl font-bold mb-6">Selamat Datang, {{ Auth::user()->name }}!</h3>
            <p class="text-gray-500 leading-relaxed mb-8">
                Anda masuk sebagai <span class="font-bold text-indigo-600 uppercase tracking-widest text-xs">{{ Auth::user()->role }}</span>. 
                Gunakan menu di sebelah kiri untuk mengelola data Anda. Aplikasi ini dirancang untuk memudahkan Anda dalam memantau perkembangan bisnis UMKM secara real-time.
            </p>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-6 bg-indigo-50 rounded-2xl">
                    <p class="text-xs font-black uppercase tracking-widest text-indigo-400 mb-1">Status Akun</p>
                    <p class="font-bold text-indigo-600">Aktif & Terverifikasi</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-2xl">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Terakhir Masuk</p>
                    <p class="font-bold text-gray-700">Hari ini, {{ date('H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="lg:col-span-1">
        <div class="bg-indigo-600 p-10 rounded-[2rem] shadow-xl shadow-indigo-100 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="text-xl font-bold mb-4">Butuh Bantuan?</h3>
                <p class="text-indigo-100 text-sm leading-relaxed mb-6">
                    Tim dukungan kami siap membantu Anda 24/7 jika Anda mengalami kendala teknis.
                </p>
                <a href="#" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-xl font-bold text-sm hover:bg-indigo-50 transition">
                    Hubungi Support
                </a>
            </div>
            <svg class="absolute -right-8 -bottom-8 w-48 h-48 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"></path></svg>
        </div>
    </div>
</div>
@endsection
