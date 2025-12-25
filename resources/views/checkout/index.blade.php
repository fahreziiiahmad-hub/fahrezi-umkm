<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - {{ config('app.name', 'UMKM Lokal') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/framer-motion@10.16.4/dist/framer-motion.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-gradient { background: radial-gradient(circle at top right, #eef2ff 0%, #f5f3ff 50%, #faf5ff 100%); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-[#fcfaff] text-gray-900 antialiased">
    <nav class="glass sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold tracking-tight">
                        <span class="gradient-text">UMKM</span><span class="text-gray-900">Lokal</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <a href="{{ route('cart.index') }}" class="font-bold text-indigo-600 hover:text-indigo-700 transition flex items-center group">
                        <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1.5 mb-4 text-xs font-black tracking-widest text-indigo-600 uppercase bg-indigo-50 rounded-full">Langkah Terakhir</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900">Selesaikan Pesanan Anda</h1>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" id="checkout-form">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Checkout Form -->
                <div class="lg:col-span-7">
                    <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-gray-50 mb-8">
                        <h3 class="text-2xl font-bold mb-8 flex items-center">
                            <span class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center text-sm font-black mr-4 shadow-lg shadow-indigo-100">1</span>
                            Informasi Pengiriman
                        </h3>
                        
                        <div class="space-y-6">
                            @guest
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Nama Lengkap</label>
                                        <input type="text" name="name" required class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300" placeholder="Nama Anda">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Email</label>
                                        <input type="email" name="email" required class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300" placeholder="nama@email.com">
                                    </div>
                                </div>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Nama Penerima</label>
                                        <div class="px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 text-gray-500 font-bold flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            {{ Auth::user()->name }}
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Email</label>
                                        <div class="px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 text-gray-500 font-bold flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            {{ Auth::user()->email }}
                                        </div>
                                    </div>
                                </div>
                            @endguest

                            <div>
                                <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Alamat Lengkap</label>
                                <textarea name="address" required rows="3" class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300" placeholder="Jl. Contoh No. 123, Kota..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-gray-50">
                        <h3 class="text-2xl font-bold mb-8 flex items-center">
                            <span class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center text-sm font-black mr-4 shadow-lg shadow-indigo-100">2</span>
                            Metode Pembayaran
                        </h3>
                        
                        <div class="p-8 rounded-[2rem] bg-indigo-600 text-white shadow-2xl shadow-indigo-200 mb-8 relative overflow-hidden group">
                            <div class="relative z-10">
                                <div class="flex justify-between items-start mb-8">
                                    <div>
                                        <p class="text-[10px] font-black uppercase tracking-widest text-indigo-200 mb-1">Transfer Bank (Manual)</p>
                                        <p class="text-2xl font-black">Bank BCA</p>
                                    </div>
                                    <div class="bg-white/20 backdrop-blur-md p-3 rounded-xl">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"></path></svg>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm font-bold text-indigo-200 uppercase tracking-widest">Nomor Rekening</p>
                                    <p class="text-3xl font-black tracking-tighter">1234 5678 90</p>
                                    <p class="text-base font-bold opacity-90 mt-2">a.n. PT UMKM Lokal Indonesia</p>
                                </div>
                            </div>
                            <svg class="absolute -right-12 -bottom-12 w-64 h-64 text-white/10 group-hover:scale-110 transition-transform duration-700" fill="currentColor" viewBox="0 0 24 24"><path d="M4 10h16v8H4v-8zm0-4h16v2H4V6zm0 14h16v2H4v-2z"></path></svg>
                        </div>
                        
                        <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl mb-10 flex items-start">
                            <svg class="w-6 h-6 text-blue-500 mr-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm text-blue-800 leading-relaxed font-medium">
                                Silakan transfer tepat sesuai total nominal. Setelah transfer, mohon upload bukti pembayaran untuk mempercepat proses verifikasi.
                            </p>
                        </div>

                        <label for="payment_proof" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-3 ml-1">Upload Bukti Transfer</label>
                        <div class="relative group">
                            <input type="file" name="payment_proof" id="payment_proof" required 
                                class="w-full px-6 py-16 rounded-[2rem] border-2 border-dashed border-gray-200 bg-gray-50 text-gray-500 file:hidden cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/30 transition-all duration-300">
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-8 h-8 text-gray-300 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                </div>
                                <p class="text-sm font-bold text-gray-500 group-hover:text-indigo-600 transition-colors">Klik untuk pilih file atau seret ke sini</p>
                                <p class="text-[10px] text-gray-300 mt-2 font-black uppercase tracking-widest">JPG, PNG, PDF (Maks. 2MB)</p>
                            </div>
                        </div>

                        <button type="submit" 
                            class="w-full mt-12 bg-indigo-600 text-white py-6 rounded-[2rem] font-black text-xl hover:bg-indigo-700 transition-all duration-300 shadow-2xl shadow-indigo-100 hover:shadow-indigo-300 transform hover:-translate-y-1">
                            Konfirmasi & Bayar Sekarang
                        </button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-5">
                    <div class="bg-white p-10 rounded-[3rem] shadow-sm border border-gray-50 sticky top-32">
                        <h2 class="text-2xl font-bold mb-10">Ringkasan Pesanan</h2>
                        <div class="space-y-8 mb-10">
                            @php $total = 0 @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <div class="flex justify-between items-center group">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 rounded-2xl overflow-hidden mr-4 border border-gray-50 shadow-sm flex-shrink-0 group-hover:scale-105 transition-transform">
                                            @if($details['image'])
                                                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $details['image']) }}" />
                                            @else
                                                <div class="w-full h-full bg-gray-50 flex items-center justify-center text-[8px] text-gray-400 font-bold">NO IMG</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 mb-1">{{ $details['name'] }}</p>
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">{{ $details['quantity'] }} Unit</p>
                                        </div>
                                    </div>
                                    <span class="font-black text-gray-900">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="pt-8 border-t border-gray-100 space-y-4">
                            <div class="flex justify-between items-center text-gray-500 font-medium">
                                <span>Subtotal</span>
                                <span class="font-bold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-500 font-medium">
                                <span>Biaya Pengiriman</span>
                                <span class="text-green-500 font-black uppercase text-xs tracking-widest">Gratis</span>
                            </div>
                            <div class="pt-6 mt-6 border-t border-gray-100 flex justify-between items-end">
                                <span class="text-gray-900 font-bold text-lg">Total Pembayaran</span>
                                <span class="text-4xl font-black text-indigo-600 tracking-tighter">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mt-10 p-6 bg-gray-50 rounded-3xl border border-gray-100">
                            <div class="flex items-center text-gray-400 text-xs font-bold uppercase tracking-widest mb-4">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Keamanan Terjamin
                            </div>
                            <p class="text-[10px] text-gray-400 leading-relaxed">
                                Data Anda dilindungi dengan enkripsi tingkat tinggi. Kami tidak pernah membagikan informasi pribadi Anda kepada pihak ketiga tanpa persetujuan Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
