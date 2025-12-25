<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Berhasil - {{ config('app.name', 'UMKM Lokal') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/framer-motion@10.16.4/dist/framer-motion.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-gradient { background: radial-gradient(circle at center, #f5f3ff 0%, #fcfaff 100%); }
    </style>
</head>
<body class="hero-gradient min-h-screen text-gray-900 antialiased flex flex-col items-center justify-center p-4">
    <div class="max-w-2xl w-full text-center py-12">
        <div class="mb-12">
            <div class="w-24 h-24 bg-green-500 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-green-200 transform rotate-12">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h1 class="text-5xl font-black text-gray-900 mb-6 tracking-tight">Pesanan Berhasil!</h1>
            <p class="text-xl text-gray-500 mb-8 leading-relaxed font-medium">
                Terima kasih, <span class="text-gray-900 font-bold">{{ $order->customer_name }}</span>! Pesanan Anda <span class="text-indigo-600 font-black">#{{ $order->order_number }}</span> telah kami terima.
            </p>
            
            <div class="inline-flex items-center px-6 py-3 bg-white rounded-2xl shadow-sm border border-gray-100 mb-12">
                <span class="text-sm font-bold text-gray-400 mr-3 uppercase tracking-widest">Total Bayar:</span>
                <span class="text-2xl font-black text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-gray-50 mb-12 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            
            <h3 class="text-2xl font-bold mb-8 relative z-10">Konfirmasi via WhatsApp</h3>
            <p class="text-gray-500 mb-8 relative z-10 leading-relaxed">
                Untuk mempercepat proses verifikasi, silakan klik tombol di bawah ini untuk mengirimkan bukti transfer dan detail pesanan Anda langsung ke WhatsApp kami.
            </p>

            @php
                $message = "Halo Admin UMKM Lokal,\n\nSaya ingin mengonfirmasi pesanan saya:\n" .
                           "Nomor Pesanan: #" . $order->order_number . "\n" .
                           "Total: Rp " . number_format($order->total_amount, 0, ',', '.') . "\n" .
                           "Nama: " . $order->customer_name . "\n\n" .
                           "Berikut saya lampirkan bukti transfernya. Terima kasih!";
                $waUrl = "https://wa.me/6281234567890?text=" . urlencode($message);
            @endphp

            <a href="{{ $waUrl }}" target="_blank" class="flex items-center justify-center w-full py-6 bg-[#25D366] text-white rounded-[2rem] font-black text-xl hover:bg-[#128C7E] transition-all duration-300 shadow-2xl shadow-green-100 hover:shadow-green-200 transform hover:-translate-y-1 group">
                <svg class="w-8 h-8 mr-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Konfirmasi via WhatsApp
            </a>
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('home') }}" class="px-10 py-5 bg-white text-gray-600 rounded-2xl font-black text-lg hover:bg-gray-50 transition-all duration-300 border border-gray-100 shadow-sm">
                Lanjut Belanja
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="px-10 py-5 bg-white text-gray-600 rounded-2xl font-black text-lg hover:bg-gray-50 transition-all duration-300 border border-gray-100 shadow-sm">
                    Ke Dashboard
                </a>
            @endauth
        </div>
        
        <p class="mt-12 text-gray-400 text-sm font-medium">
            Pesanan Anda aman bersama kami. <a href="#" class="text-indigo-600 font-bold hover:underline">Syarat & Ketentuan</a>
        </p>
    </div>
</body>
</html>
