<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = Order::where('email', Auth::user()->email)
            ->with('items')
            ->latest()
            ->get();
        return view('shop.orders', compact('orders'));
    }
}
