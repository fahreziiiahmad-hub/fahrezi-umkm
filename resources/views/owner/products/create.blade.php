@extends('layouts.dashboard')

@section('title', 'Tambah Produk')
@section('header', 'Tambah Produk Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-[2rem] p-10 shadow-xl border border-gray-50">
        <form action="{{ route('owner.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-8">
                <div>
                    <label for="name" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Nama Produk</label>
                    <input type="text" name="name" id="name" required 
                        class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all">
                </div>

                <div>
                    <label for="description" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Deskripsi Produk</label>
                    <textarea name="description" id="description" rows="4" required 
                        class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <label for="price" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="price" required 
                            class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all">
                    </div>
                    <div>
                        <label for="stock" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Stok</label>
                        <input type="number" name="stock" id="stock" required 
                            class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Kategori</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($categories as $category)
                            <label class="flex items-center p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-indigo-50 transition-colors group">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-3 text-sm font-bold text-gray-700 group-hover:text-indigo-600">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Gambar Produk</label>
                    <div class="relative group">
                        <input type="file" name="image" id="image" required 
                            class="w-full px-6 py-12 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 text-gray-500 file:hidden cursor-pointer hover:border-indigo-400 transition-colors">
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <svg class="w-10 h-10 text-gray-300 mb-2 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <p class="text-sm font-bold text-gray-400 group-hover:text-indigo-600 transition-colors">Klik untuk upload gambar</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex space-x-4">
                    <button type="submit" class="flex-grow bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-100">
                        Simpan Produk
                    </button>
                    <a href="{{ route('owner.products.index') }}" class="px-10 bg-gray-100 text-gray-500 py-5 rounded-2xl font-black text-lg hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
