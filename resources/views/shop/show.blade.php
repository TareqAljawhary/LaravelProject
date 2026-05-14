@extends('layouts.shop')

@section('title', $product->title)

@section('content')
    <div class="container mt-4">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-5">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="img-fluid rounded shadow" style="width: 100%;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                         style="height: 400px;">
                        <i class="fas fa-image fa-5x"></i>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="col-md-7">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="/shop">Shop</a></li>
                        <li class="breadcrumb-item active">{{ $product->title }}</li>
                    </ol>
                </nav>

                <h1>{{ $product->title }}</h1>

                @if($product->category)
                    <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                @endif

                <div class="d-flex align-items-center mb-3">
                    <h2 class="text-primary me-3">${{ $product->price }}</h2>
                    @if($product->discount > 0)
                        <span class="badge bg-danger fs-6">{{ $product->discount }}% OFF</span>
                    @endif
                </div>

                <p class="lead">{{ $product->description }}</p>
                <p>{{ $product->detail }}</p>

                <table class="table table-bordered w-50">
                    <tr>
                        <th>Stock</th>
                        <td>{{ $product->stock }} units</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($product->status)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-3">
                    <a href="/cart/add/{{ $product->id }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </a>
                    <a href="/shop" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left"></i> Back to Shop
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
