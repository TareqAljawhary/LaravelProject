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
            'city'       => 'required|string',
            'country'    => 'required|string',
        ]);

        $cartItems = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingPrice = $subtotal >= 50 ? 0 : 9.99;
        $total = $subtotal + $shippingPrice;

        $order = Order::create([
            'name'            => $request->first_name . ' ' . $request->last_name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'address'         => $request->address,
            'city'            => $request->city,
            'country'         => $request->country,
            'zip_code'        => $request->zip,
            'subtotal'        => $subtotal,
            'shipping_price'  => $shippingPrice,
            'total'           => $total,
            'shipping_method' => 'standard',
            'payment_method'  => $request->payment_method,
            'status'          => 'New',
        ]);

        foreach ($cartItems as $id => $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $id,
                'product_title' => $item['title'],
                'price'         => $item['price'],
                'quantity'      => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('checkout.confirmation', $order->id);
    }

    public function confirmation($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('shop.confirmation', compact('order'));
    }
}
