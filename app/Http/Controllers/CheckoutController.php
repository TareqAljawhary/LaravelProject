<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if (count($cartItems) == 0) {
            return redirect('/cart')->with('error', 'Your cart is empty!');
        }

        return view('shop.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string',
        ]);

        $cartItems = session()->get('cart', []);
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'name'    => $request->first_name . ' ' . $request->last_name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address . ', ' . $request->city . ', ' . $request->state . ', ' . $request->zip . ', ' . $request->country,
            'total'   => $total,
            'status'  => 'pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_title' => $item['title'],
                'price'         => $item['price'],
                'quantity'      => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect('/order/confirmation/' . $order->id);
    }

    public function confirmation($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('shop.confirmation', compact('order'));
    }
}
