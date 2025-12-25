@extends('layouts.dashboard')

@section('title', 'Produk Saya')
@section('header', 'Produk Saya')

@section('content')
<div class="flex justify-between items-center mb-8">
    <p class="text-gray-500">Kelola semua produk UMKM Anda di sini.</p>
    <a href="{{ route('owner.products.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
        + Tambah Produk Baru
    </a>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50/50 text-gray-400 uppercase text-[10px] font-black tracking-widest leading-normal">
                <th class="py-6 px-8">Produk</th>
                <th class="py-6 px-4">Kategori</th>
                <th class="py-6 px-4 text-center">Harga</th>
                <th class="py-6 px-4 text-center">Stok</th>
                <th class="py-6 px-8 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm">
            @forelse($products as $product)
                <tr class="border-b border-gray-50 hover:bg-gray-50/30 transition-colors">
                    <td class="py-6 px-8">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden mr-4 shadow-sm border border-gray-100 flex-shrink-0">
                                @if($product->images->first())
                                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $product->images->first()->image_path) }}" />
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-[10px] text-gray-400 font-bold">NO IMG</div>
                                @endif
                            </div>
                            <div>
                                <span class="font-bold text-gray-900 text-base block mb-1">{{ $product->name }}</span>
                                <span class="text-xs text-gray-400 font-medium line-clamp-1">{{ $product->description }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-6 px-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($product->categories as $category)
                                <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded-md text-[10px] font-bold">{{ $category->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-6 px-4 text-center font-bold text-gray-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="py-6 px-4 text-center">
                        <span class="px-3 py-1 {{ $product->stock > 10 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} rounded-full text-[10px] font-black">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="py-6 px-8 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('owner.products.edit', $product) }}" class="p-2 bg-blue-50 text-blue-500 rounded-xl hover:bg-blue-500 hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('owner.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <p class="text-gray-500 font-bold">Belum ada produk.</p>
                        <a href="{{ route('owner.products.create') }}" class="mt-4 inline-block text-indigo-600 font-bold">Tambah Produk Pertama &rarr;</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $products->links() }}
</div>
@endsection
