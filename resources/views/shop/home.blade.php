@extends('layouts.shop')

@section('title', 'Welcome to MyShop')

@section('content')

    <!-- Hero Section -->
    <div class="bg-dark text-white py-5 mb-5">
        <div class="container text-center">
            <h1 class="display-4">Welcome to MyShop</h1>
            <p class="lead">Find the best products at the best prices</p>
            <a href="/shop" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="container mb-5">
        <h2 class="mb-4">Featured Products</h2>
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="height: 200px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text text-muted">{{ $product->description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">${{ $product->price }}</span>
                                @if($product->discount > 0)
                                    <span class="badge bg-danger">{{ $product->discount }}% OFF</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="/shop/{{ $product->id }}" class="btn btn-primary w-100">View Product</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No products found.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-light py-5">
        <div class="container">
            <h2 class="mb-4">Shop by Category</h2>
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-md-3 mb-3">
                        <a href="/shop?category={{ $category->id }}" class="text-decoration-none">
                            <div class="card text-center p-3 h-100">
                                <i class="fas fa-tags fa-2x text-primary mb-2"></i>
                                <h5>{{ $category->name }}</h5>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection
