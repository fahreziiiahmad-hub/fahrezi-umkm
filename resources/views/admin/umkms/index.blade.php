@extends('layouts.dashboard')

@section('title', 'Manajemen UMKM')
@section('header', 'Manajemen UMKM')

@section('content')
<div class="flex justify-between items-center mb-8">
    <p class="text-gray-500">Setujui atau tolak pendaftaran UMKM baru.</p>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50/50 text-gray-400 uppercase text-[10px] font-black tracking-widest leading-normal">
                <th class="py-6 px-8">UMKM</th>
                <th class="py-6 px-4">Pemilik</th>
                <th class="py-6 px-4">Kontak</th>
                <th class="py-6 px-4 text-center">Status</th>
                <th class="py-6 px-8 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm">
            @forelse($umkms as $umkm)
                <tr class="border-b border-gray-50 hover:bg-gray-50/30 transition-colors">
                    <td class="py-6 px-8">
                        <div>
                            <span class="font-bold text-gray-900 text-base block mb-1">{{ $umkm->name }}</span>
                            <span class="text-xs text-gray-400 font-medium line-clamp-1">{{ $umkm->address }}</span>
                        </div>
                    </td>
                    <td class="py-6 px-4">
                        <span class="font-medium text-gray-700">{{ $umkm->user->name }}</span>
                    </td>
                    <td class="py-6 px-4">
                        <span class="text-gray-500">{{ $umkm->contact }}</span>
                    </td>
                    <td class="py-6 px-4 text-center">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-yellow-50 text-yellow-600',
                                'approved' => 'bg-green-50 text-green-600',
                                'rejected' => 'bg-red-50 text-red-600',
                            ];
                        @endphp
                        <span class="px-3 py-1 {{ $statusClasses[$umkm->status] }} rounded-full text-[10px] font-black uppercase tracking-widest">
                            {{ $umkm->status }}
                        </span>
                    </td>
                    <td class="py-6 px-8 text-right">
                        @if($umkm->status == 'pending')
                            <div class="flex justify-end space-x-2">
                                <form action="{{ route('admin.umkms.approve', $umkm) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl text-xs font-bold hover:bg-green-700 transition shadow-md shadow-green-100">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.umkms.reject', $umkm) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-500 rounded-xl text-xs font-bold hover:bg-red-500 transition">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">Sudah diproses</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <p class="text-gray-500 font-bold">Tidak ada data UMKM.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $umkms->links() }}
</div>
@endsection
