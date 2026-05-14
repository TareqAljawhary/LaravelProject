@extends('layouts.shop')

@section('title', 'Shop')

@section('content')
    <div class="container mt-4">
        <div class="row">

            <!-- Sidebar Categories -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="/shop" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                            All Products
                        </a>
                        @foreach($categories as $category)
                            <a href="/shop?category={{ $category->id }}"
                               class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-md-9">
                <h3 class="mb-4">
                    {{ request('category') ? $categories->find(request('category'))->name ?? 'Products' : 'All Products' }}
                </h3>
                <div class="row">
                    @forelse($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="card-img-top" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                         style="height: 180px;">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $product->title }}</h6>
                                    <p class="text-muted small">{{ Str::limit($product->description, 60) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h6 text-primary mb-0">${{ $product->price }}</span>
                                        @if($product->discount > 0)
                                            <span class="badge bg-danger">{{ $product->discount }}% OFF</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a href="/shop/{{ $product->id }}" class="btn btn-primary btn-sm w-100">View Product</a>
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

        </div>
    </div>
@endsection
