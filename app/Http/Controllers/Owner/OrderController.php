<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $umkm = Auth::user()->umkm;
        if (!$umkm) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki profil UMKM.');
        }

        // Get orders that contain products from this UMKM
        $orders = Order::whereHas('items.product', function($query) use ($umkm) {
            $query->where('umkm_id', $umkm->id);
        })->with(['user', 'items' => function($query) use ($umkm) {
            $query->whereHas('product', function($q) use ($umkm) {
                $q->where('umkm_id', $umkm->id);
            })->with('product');
        }])->latest()->paginate(10);

        return view('owner.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,processing,shipped,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
