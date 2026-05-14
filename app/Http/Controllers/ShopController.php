<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $products = Product::where('status', 1)->take(8)->get();
        $categories = Category::all();
        return view('shop.home', compact('products', 'categories'));
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $products = Product::where('status', 1)
            ->when($request->category, function ($query) use ($request) {
                return $query->where('category_id', $request->category);
            })
            ->get();
        return view('shop.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('shop.show', compact('product'));
    }
}
