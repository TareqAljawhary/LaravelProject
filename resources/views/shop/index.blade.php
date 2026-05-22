@extends('layouts.shop')

@section('title', 'Shop')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">Shop</span>
@endsection

@section('content')
    <div class="container" style="padding: 40px 0 60px;">
        <div class="row g-4">

            {{-- ── LEFT SIDEBAR ── --}}
            <div class="col-lg-3">

                {{-- Search Box --}}
                <div style="margin-bottom: 28px;">
                    <div class="widget-title">Search</div>
                    <form action="{{ route('shop.index') }}" method="GET">
                        <div style="display:flex; border:2px solid var(--border); border-radius:3px; overflow:hidden; height:42px;">
                            <input type="text" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search products..."
                                   style="flex:1; border:none; padding:0 14px; font-size:13px; outline:none;">
                            <button type="submit"
                                    style="background:var(--primary); border:none; color:#fff; padding:0 14px; cursor:pointer;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Categories --}}
                <div style="margin-bottom: 28px;">
                    <div class="widget-title">Categories</div>
                    <ul class="cat-filter-list">
                        <li>
                            <a href="{{ route('shop.index') }}"
                               class="{{ !request('category') ? 'active' : '' }}">
                                <span>All Products</span>
                                <span style="font-size:12px; color:#999;">{{ \App\Models\Product::count() }}</span>
                            </a>
                        </li>
                        @foreach($categories->whereNull('parent_id') as $cat)
                            <li>
                                <a href="{{ route('shop.index', ['category' => $cat->id, 'search' => request('search')]) }}"
                                   class="{{ request('category') == $cat->id ? 'active' : '' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span style="font-size:12px; color:#999;">
                {{ $cat->products->count() + $cat->children->sum(fn($child) => $child->products->count()) }}
            </span>
                                </a>
                            </li>
                            @foreach($cat->children as $child)
                                <li>
                                    <a href="{{ route('shop.index', ['category' => $child->id, 'search' => request('search')]) }}"
                                       class="{{ request('category') == $child->id ? 'active' : '' }}"
                                       style="padding-left:16px; font-size:12px; color:#888;">
                                        <span><i class="fas fa-angle-right me-1"></i> {{ $child->name }}</span>
                                        <span style="font-size:12px; color:#999;">{{ $child->products->count() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>

                {{-- Price Filter --}}
                <div style="margin-bottom: 28px;">
                    <div class="widget-title">Price Range</div>
                    <form action="{{ route('shop.index') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <div class="d-flex gap-2 align-items-center mb-3">
                            <input type="number" name="min_price"
                                   value="{{ request('min_price') }}"
                                   placeholder="Min $"
                                   style="width:50%; border:1px solid var(--border);
                                      padding:8px 10px; font-size:13px; outline:none;
                                      border-radius:3px;">
                            <span style="color:#999;">—</span>
                            <input type="number" name="max_price"
                                   value="{{ request('max_price') }}"
                                   placeholder="Max $"
                                   style="width:50%; border:1px solid var(--border);
                                      padding:8px 10px; font-size:13px; outline:none;
                                      border-radius:3px;">
                        </div>
                        <button type="submit" class="btn-emart w-100" style="border-radius:3px; justify-content:center;">
                            Filter
                        </button>
                    </form>
                </div>

                {{-- Clear Filters --}}
                @if(request()->hasAny(['category', 'search', 'min_price', 'max_price']))
                    <a href="{{ route('shop.index') }}"
                       style="display:block; text-align:center; font-size:13px;
                      color:var(--primary); border:1px dashed var(--primary);
                      padding:9px; border-radius:3px;">
                        <i class="fas fa-times me-1"></i> Clear All Filters
                    </a>
                @endif

            </div>

            {{-- ── RIGHT PRODUCT GRID ── --}}
            <div class="col-lg-9">

                {{-- Top Bar --}}
                <div class="d-flex justify-content-between align-items-center mb-4"
                     style="border-bottom:1px solid var(--border); padding-bottom:14px;">
                    <div>
                    <span style="font-size:13px; color:#999;">
                        Showing
                        <strong style="color:var(--navy);">{{ $products->count() }}</strong>
                        products
                        @if(request('search'))
                            for <strong style="color:var(--primary);">"{{ request('search') }}"</strong>
                        @endif
                        @if(request('category'))
                            @php $activeCat = $categories->find(request('category')); @endphp
                            @if($activeCat)
                                in <strong style="color:var(--primary);">{{ $activeCat->name }}</strong>
                            @endif
                        @endif
                    </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size:13px; color:#999;">Sort by:</span>
                        <form action="{{ route('shop.index') }}" method="GET" id="sort-form">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            <select name="sort" onchange="document.getElementById('sort-form').submit()"
                                    style="border:1px solid var(--border); padding:7px 12px;
                                       font-size:13px; outline:none; border-radius:3px; cursor:pointer;">
                                <option value="latest"    {{ request('sort') == 'latest'     ? 'selected' : '' }}>Latest</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc'  ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc"{{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="name_asc"  {{ request('sort') == 'name_asc'   ? 'selected' : '' }}>Name: A–Z</option>
                            </select>
                        </form>
                    </div>
                </div>

                {{-- Product Grid --}}
                @if($products->count() > 0)
                    <div class="row g-3">
                        @foreach($products as $product)
                            <div class="col-lg-4 col-md-6">
                                <div class="product-card">

                                    {{-- Badges --}}
                                    @if($product->created_at->diffInDays() < 30)
                                        <span class="badge-new">New</span>
                                    @endif

                                    {{-- Image --}}
                                    <div class="prod-img-wrap">
                                        <a href="{{ route('shop.show', $product->id) }}">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                     alt="{{ $product->title }}">
                                            @else
                                                <div style="height:220px;
                                                background:linear-gradient(135deg,#1a1a2e,#16213e);
                                                display:flex; align-items:center; justify-content:center;">
                                                    <i class="fas fa-image"
                                                       style="font-size:48px; color:rgba(233,69,96,0.4);"></i>
                                                </div>
                                            @endif
                                        </a>
                                    </div>

                                    <div class="card-body">
                                        @if($product->category)
                                            <div class="prod-category-tag">{{ $product->category->name }}</div>
                                        @endif

                                        <div class="prod-name">
                                            <a href="{{ route('shop.show', $product->id) }}" style="color:inherit;">
                                                {{ $product->title }}
                                            </a>
                                        </div>

                                        <div class="stars mb-2">
                                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <span style="font-size:11px; color:#999; margin-left:4px;">(4)</span>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between">
                                            @if($product->discount > 0)
                                                <span class="prod-price">${{ number_format($product->getDiscountedPrice(), 2) }}</span>
                                                <span class="prod-price-old">${{ number_format($product->price, 2) }}</span>
                                            @else
                                                <span class="prod-price">${{ number_format($product->price, 2) }}</span>
                                            @endif                                            <a href="{{ route('shop.show', $product->id) }}"
                                               class="btn-emart"
                                               style="padding:7px 14px; font-size:12px; border-radius:3px;">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                @else
                    {{-- Empty State --}}
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x mb-3" style="color:var(--primary); opacity:0.4;"></i>
                        <h5 style="color:var(--navy); font-weight:700;">No products found</h5>
                        <p style="color:#999; font-size:14px;">Try adjusting your search or filter criteria.</p>
                        <a href="{{ route('shop.index') }}" class="btn-emart mt-2" style="border-radius:3px;">
                            Clear Filters
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
