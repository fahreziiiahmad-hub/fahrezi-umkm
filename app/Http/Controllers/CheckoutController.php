<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $rules = [
            'address' => 'required|string|max:255',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
        }

        $request->validate($rules);

        $cart = session()->get('cart');
        $totalAmount = 0;
        foreach($cart as $id => $details) {
            $totalAmount += $details['price'] * $details['quantity'];
        }

        $imagePath = null;
        if ($request->hasFile('payment_proof')) {
            $imagePath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => Auth::check() ? Auth::user()->name : $request->name,
            'customer_email' => Auth::check() ? Auth::user()->email : $request->email,
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'shipping_address' => $request->address,
            'payment_proof' => $imagePath,
        ]);

        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success()
    {
        $order = Order::where('order_number', request()->order)->firstOrFail();
        return view('checkout.success', compact('order'));
    }
}
