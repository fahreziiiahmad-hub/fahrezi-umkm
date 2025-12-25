<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - {{ config('app.name', 'UMKM Lokal') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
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
                    <a href="{{ route('home') }}" class="font-bold text-indigo-600 hover:text-indigo-700 transition flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900">Keranjang Belanja</h1>
            <span class="ml-4 px-4 py-1 bg-indigo-50 text-indigo-600 rounded-full text-sm font-bold">{{ count((array) session('cart')) }} Produk</span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
                <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('cart'))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-400 uppercase text-[10px] font-black tracking-widest leading-normal">
                                    <th class="py-6 px-8">Produk</th>
                                    <th class="py-6 px-4 text-center">Harga</th>
                                    <th class="py-6 px-4 text-center">Jumlah</th>
                                    <th class="py-6 px-4 text-center">Subtotal</th>
                                    <th class="py-6 px-8 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm">
                                @php $total = 0 @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php $total += $details['price'] * $details['quantity'] @endphp
                                    <tr class="border-b border-gray-50 hover:bg-gray-50/30 transition-colors" data-id="{{ $id }}">
                                        <td class="py-6 px-8">
                                            <div class="flex items-center">
                                                <div class="w-20 h-20 rounded-2xl overflow-hidden mr-4 shadow-sm border border-gray-100">
                                                    @if($details['image'])
                                                        <img class="w-full h-full object-cover" src="{{ asset('storage/' . $details['image']) }}" />
                                                    @else
                                                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-[10px] text-gray-400 font-bold">NO IMG</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="font-bold text-gray-900 text-base block mb-1">{{ $details['name'] }}</span>
                                                    <span class="text-xs text-gray-400 font-medium">Tersedia</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-6 px-4 text-center font-bold text-gray-900">
                                            Rp {{ number_format($details['price'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-6 px-4 text-center">
                                            <div class="inline-flex items-center bg-gray-50 rounded-xl p-1 border border-gray-100">
                                                <input type="number" value="{{ $details['quantity'] }}" 
                                                    class="quantity update-cart w-12 text-center bg-transparent border-none focus:ring-0 font-bold text-gray-900" min="1">
                                            </div>
                                        </td>
                                        <td class="py-6 px-4 text-center font-black text-indigo-600">
                                            Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-6 px-8 text-right">
                                            <button class="remove-from-cart p-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-gray-50 sticky top-32">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Ringkasan</h3>
                        <div class="space-y-6 mb-8">
                            <div class="flex justify-between text-gray-500 font-medium">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500 font-medium">
                                <span>Pengiriman</span>
                                <span class="text-green-500 font-bold">Gratis</span>
                            </div>
                            <div class="pt-6 border-t border-gray-100 flex justify-between items-end">
                                <span class="text-gray-900 font-bold">Total Pembayaran</span>
                                <span class="text-3xl font-black text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('checkout.index') }}" 
                            class="block w-full bg-indigo-600 text-white text-center py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition shadow-lg hover:shadow-indigo-200">
                            Lanjut ke Checkout
                        </a>
                        <p class="mt-6 text-center text-xs text-gray-400 font-medium">
                            Pajak sudah termasuk dalam total harga.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-32 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 shadow-inner">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Anda Kosong</h3>
                <p class="text-gray-500 max-w-sm mx-auto mb-8">Sepertinya Anda belum menambahkan produk apapun ke keranjang belanja.</p>
                <a href="{{ route('home') }}" class="inline-block bg-indigo-600 text-white px-10 py-4 rounded-full font-bold hover:bg-indigo-700 transition shadow-lg">Mulai Belanja Sekarang</a>
            </div>
        @endif
    </div>

    <script type="text/javascript">
        $(".update-cart").change(function (e) {
            e.preventDefault();
            var ele = $(this);
            $.ajax({
                url: '{{ route('cart.update') }}',
                method: "patch",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: ele.parents("tr").attr("data-id"), 
                    quantity: ele.parents("tr").find(".quantity").val()
                },
                success: function (response) {
                   window.location.reload();
                }
            });
        });

        $(".remove-from-cart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            if(confirm("Apakah Anda yakin ingin menghapus produk ini dari keranjang?")) {
                $.ajax({
                    url: '{{ route('cart.remove') }}',
                    method: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}', 
                        id: ele.parents("tr").attr("data-id")
                    },
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });
    </script>
</body>
</html>
