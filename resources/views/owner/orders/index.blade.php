@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk')
@section('header', 'Pesanan Masuk')

@section('content')
<div class="flex justify-between items-center mb-8">
    <p class="text-gray-500">Kelola pesanan dari pelanggan Anda.</p>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50/50 text-gray-400 uppercase text-[10px] font-black tracking-widest leading-normal">
                <th class="py-6 px-8">No. Pesanan</th>
                <th class="py-6 px-4">Pelanggan</th>
                <th class="py-6 px-4">Produk</th>
                <th class="py-6 px-4 text-center">Total</th>
                <th class="py-6 px-4 text-center">Status</th>
                <th class="py-6 px-8 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm">
            @forelse($orders as $order)
                <tr class="border-b border-gray-50 hover:bg-gray-50/30 transition-colors">
                    <td class="py-6 px-8">
                        <span class="font-black text-gray-900">{{ $order->order_number }}</span>
                        <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </td>
                    <td class="py-6 px-4">
                        <span class="font-bold text-gray-700">{{ $order->user->name }}</span>
                        <p class="text-xs text-gray-400 truncate max-w-[150px]">{{ $order->shipping_address }}</p>
                    </td>
                    <td class="py-6 px-4">
                        <div class="space-y-1">
                            @foreach($order->items as $item)
                                <p class="text-xs font-medium"><span class="font-bold">{{ $item->quantity }}x</span> {{ $item->product->name }}</p>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-6 px-4 text-center font-black text-indigo-600">
                        Rp {{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', '.') }}
                    </td>
                    <td class="py-6 px-4 text-center">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-yellow-50 text-yellow-600',
                                'processing' => 'bg-blue-50 text-blue-600',
                                'shipped' => 'bg-indigo-50 text-indigo-600',
                                'completed' => 'bg-green-50 text-green-600',
                                'cancelled' => 'bg-red-50 text-red-600',
                            ];
                        @endphp
                        <span class="px-3 py-1 {{ $statusClasses[$order->status] }} rounded-full text-[10px] font-black uppercase tracking-widest">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="py-6 px-8 text-right">
                        <form action="{{ route('owner.orders.update-status', $order) }}" method="POST" class="flex items-center justify-end space-x-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="text-[10px] font-bold bg-gray-50 border-none rounded-lg focus:ring-2 focus:ring-indigo-100 py-1 pl-2 pr-8">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Proses</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Kirim</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <p class="text-gray-500 font-bold">Belum ada pesanan.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $orders->links() }}
</div>
@endsection
