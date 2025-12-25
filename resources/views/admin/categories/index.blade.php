@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('header', 'Manajemen Kategori')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-50">
            <h3 class="text-xl font-bold mb-6">Tambah Kategori</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Nama Kategori</label>
                        <input type="text" name="name" id="name" required 
                            class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all">
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 uppercase text-[10px] font-black tracking-widest leading-normal">
                        <th class="py-6 px-8">Nama Kategori</th>
                        <th class="py-6 px-4">Slug</th>
                        <th class="py-6 px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    @forelse($categories as $category)
                        <tr class="border-b border-gray-50 hover:bg-gray-50/30 transition-colors">
                            <td class="py-6 px-8 font-bold text-gray-900 text-base">
                                {{ $category->name }}
                            </td>
                            <td class="py-6 px-4">
                                <span class="text-gray-400 font-medium">{{ $category->slug }}</span>
                            </td>
                            <td class="py-6 px-8 text-right">
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-20 text-center">
                                <p class="text-gray-500 font-bold">Belum ada kategori.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-8">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
