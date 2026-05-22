@extends('layouts.shop')

@section('title', 'Home')

@section('content')

    {{-- ── HERO SECTION ── --}}
    <div style="background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%); padding: 80px 0; position: relative; overflow: hidden;">

        {{-- Background decoration --}}
        <div style="position:absolute;top:-60px;right:-60px;width:400px;height:400px;
                background:rgba(233,69,96,0.08);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-80px;left:-40px;width:300px;height:300px;
                background:rgba(233,69,96,0.05);border-radius:50%;"></div>

        <div class="container" style="position:relative;z-index:2;">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div style="display:inline-block; background:var(--primary);
                            color:#fff; font-size:12px; font-weight:700;
                            padding:5px 14px; border-radius:20px;
                            letter-spacing:1px; margin-bottom:20px;">
                        ✦ NEW ARRIVALS 2025
                    </div>
                    <h1 style="font-size:48px; font-weight:900; color:#fff;
                           line-height:1.15; margin-bottom:18px;">
                        Find Your <span style="color:var(--primary);">Perfect</span><br>Product
                    </h1>
                    <p style="font-size:15px; color:#aaa; margin-bottom:32px; line-height:1.8; max-width:420px;">
                        Browse hundreds of products at the best prices. Quality guaranteed with fast delivery to your door.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('shop.index') }}" class="btn-emart" style="border-radius:4px; padding:13px 32px; font-size:14px;">
                            SHOP NOW <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('shop.index') }}" class="btn-emart-outline" style="border-radius:4px; padding:13px 32px; font-size:14px; border-color:rgba(255,255,255,0.3); color:#fff;">
                            VIEW ALL DEALS
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 text-center d-none d-lg-block">
                    <div style="position:relative; display:inline-block;">
                        <div style="width:280px; height:280px; background:rgba(233,69,96,0.15);
                                border-radius:50%; display:flex; align-items:center;
                                justify-content:center; margin:auto;">
                            <i class="fas fa-shopping-bag" style="font-size:120px; color:rgba(233,69,96,0.4);"></i>
                        </div>
                        {{-- Floating badges --}}
                        <div style="position:absolute; top:20px; right:0;
                                background:#fff; border-radius:10px; padding:10px 16px;
                                box-shadow:0 8px 24px rgba(0,0,0,0.3); font-size:12px;">
                            <div style="font-weight:700; color:var(--navy);">Hot Deals</div>
                            <div style="color:var(--primary); font-weight:700;">Up to 50% OFF</div>
                        </div>
                        <div style="position:absolute; bottom:30px; left:0;
                                background:#fff; border-radius:10px; padding:10px 16px;
                                box-shadow:0 8px 24px rgba(0,0,0,0.3); font-size:12px;">
                            <div style="font-weight:700; color:var(--navy);">Free Shipping</div>
                            <div style="color:#888;">On orders over $50</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── FEATURE STRIPS ── --}}
    <div style="background:#f8f8f8; border-bottom:1px solid var(--border); padding:18px 0;">
        <div class="container">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-shipping-fast" style="color:var(--primary); font-size:22px;"></i>
                        <div style="text-align:left;">
                            <div style="font-size:13px; font-weight:700; color:var(--navy);">Free Shipping</div>
                            <div style="font-size:11px; color:#999;">Orders over $50</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-undo-alt" style="color:var(--primary); font-size:22px;"></i>
                        <div style="text-align:left;">
                            <div style="font-size:13px; font-weight:700; color:var(--navy);">Easy Returns</div>
                            <div style="font-size:11px; color:#999;">30-day return policy</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-lock" style="color:var(--primary); font-size:22px;"></i>
                        <div style="text-align:left;">
                            <div style="font-size:13px; font-weight:700; color:var(--navy);">Secure Payment</div>
                            <div style="font-size:11px; color:#999;">100% protected</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-headset" style="color:var(--primary); font-size:22px;"></i>
                        <div style="text-align:left;">
                            <div style="font-size:13px; font-weight:700; color:var(--navy);">24/7 Support</div>
                            <div style="font-size:11px; color:#999;">Dedicated support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── FEATURED PRODUCTS ── --}}
    <div class="container" style="padding: 60px 0 40px;">
        <div class="section-title">Featured Products</div>
        <div class="section-underline"></div>

        <div class="row g-3">
            @forelse($featuredProducts ?? [] as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card">
                        {{-- Badges --}}
                        @if($product->created_at->diffInDays() < 30)
                            <span class="badge-new">New</span>
                        @endif

                        {{-- Image --}}
                        <div class="prod-img-wrap">
                            <a href="{{ route('shop.show', $product->id) }}">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                                @else
                                    <div style="height:220px; background:linear-gradient(135deg,#1a1a2e,#16213e);
                                        display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-image" style="font-size:48px; color:rgba(233,69,96,0.4);"></i>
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
                            <div class="d-flex align-items-center mb-10">
                        <span class="stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div>
                                    @if($product->discount > 0)
                                        <span class="prod-price">${{ number_format($product->getDiscountedPrice(), 2) }}</span>
                                        <span class="prod-price-old">${{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="prod-price">${{ number_format($product->price, 2) }}</span>
                                    @endif                                </div>
                                <a href="{{ route('shop.show', $product->id) }}"
                                   class="btn-emart" style="padding:7px 14px; font-size:12px; border-radius:3px;">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="color:#999;">
                    <i class="fas fa-box-open fa-3x mb-3" style="color:var(--primary); opacity:0.4;"></i>
                    <p>No featured products yet.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('shop.index') }}" class="btn-emart" style="border-radius:25px; padding:13px 36px;">
                View All Products <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    {{-- ── SHOP BY CATEGORY ── --}}
    <div style="background:#f8f8f8; padding:60px 0;">
        <div class="container">
            <div class="section-title">Shop by Category</div>
            <div class="section-underline"></div>

            <div class="row g-3">
                @foreach(\App\Models\Category::whereNull('parent_id')->with('children.products')->withCount('products')->get() as $cat)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="{{ route('shop.index', ['category' => $cat->id]) }}"
                           style="display:block; background:#fff;
                          border:1px solid var(--border); padding:30px 20px;
                          text-align:center; transition:all 0.25s;
                          border-radius:4px;"
                           onmouseover="this.style.borderColor='var(--primary)';this.style.boxShadow='0 6px 20px rgba(233,69,96,0.15)';this.style.transform='translateY(-3px)'"
                           onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.transform='translateY(0)'">
                            <div style="width:60px; height:60px; background:rgba(233,69,96,0.1);
                                border-radius:50%; display:flex; align-items:center;
                                justify-content:center; margin:0 auto 14px;">
                                <i class="fas fa-tags" style="font-size:22px; color:var(--primary);"></i>
                            </div>
                            <div style="font-size:14px; font-weight:700; color:var(--navy);">{{ $cat->name }}</div>
                            <div style="font-size:12px; color:#999; margin-top:4px;">
                                {{ $cat->products_count + $cat->children->sum(fn($child) => $child->products->count()) }} Products
                            </div>                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── PROMO BANNER ── --}}
    <div style="background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%); padding:60px 0;">
        <div class="container text-center">
            <div style="font-size:13px; color:var(--primary); font-weight:700;
                    letter-spacing:2px; text-transform:uppercase; margin-bottom:12px;">
                Limited Time Offer
            </div>
            <h2 style="font-size:36px; font-weight:900; color:#fff; margin-bottom:14px;">
                Hot Deals — Up to <span style="color:var(--primary);">50% OFF</span>
            </h2>
            <p style="color:#aaa; font-size:15px; margin-bottom:28px;">
                Don't miss out. Shop our best deals before they're gone.
            </p>
            <a href="{{ route('shop.index') }}" class="btn-emart" style="border-radius:4px; padding:14px 40px; font-size:15px;">
                SHOP THE SALE <i class="fas fa-fire ms-2"></i>
            </a>
        </div>
    </div>

@endsection
