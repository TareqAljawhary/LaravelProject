<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = new Product();
        $product->category_id = $request->category_id;
        $product->user_id = Auth::id();
        $product->title = $request->title;
        $product->brand = $request->brand;
        $product->keywords = $request->keywords;
        $product->description = $request->description;
        $product->detail = $request->detail;
        $product->image = $imagePath;
        $product->price = $request->price;
        $product->stock = $request->stock ?? 0;
        $product->minstock = $request->minstock ?? 0;
        $product->discount = $request->discount ?? 0;
        $product->status = $request->status ?? 0;
        $product->save();

        return redirect()->route('admin.product.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $product->category_id = $request->category_id;
        $product->user_id = Auth::id();
        $product->title = $request->title;
        $product->brand = $request->brand;
        $product->keywords = $request->keywords;
        $product->description = $request->description;
        $product->detail = $request->detail;
        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }
        $product->price = $request->price;
        $product->stock = $request->stock ?? 0;
        $product->minstock = $request->minstock ?? 0;
        $product->discount = $request->discount ?? 0;
        $product->status = $request->status ?? 0;
        $product->save();

        return redirect()->route('admin.product.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.product.index')
            ->with('success', 'Product deleted successfully.');
    }
}
