<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('status', 1)->take(8)->get();
        $categories = Category::with('children.products', 'products')->get();        return view('shop.home', compact('featuredProducts', 'categories'));
    }

    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::where('status', 1)
            ->when($request->category, function($q) use ($request) {
                // Get the category and all its children IDs
                $categoryIds = Category::where('id', $request->category)
                    ->orWhere('parent_id', $request->category)
                    ->pluck('id');
                return $q->whereIn('category_id', $categoryIds);
            })
            ->when($request->search,    fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->min_price, fn($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->max_price, fn($q) => $q->where('price', '<=', $request->max_price))
            ->when($request->sort == 'price_asc',  fn($q) => $q->orderBy('price', 'asc'))
            ->when($request->sort == 'price_desc', fn($q) => $q->orderBy('price', 'desc'))
            ->when($request->sort == 'name_asc',   fn($q) => $q->orderBy('title', 'asc'))
            ->when(!$request->sort,                fn($q) => $q->latest())
            ->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();
        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
