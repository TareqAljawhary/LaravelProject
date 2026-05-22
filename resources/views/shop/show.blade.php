@extends('layouts.shop')

@section('title', $product->title)

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <a href="{{ route('shop.index') }}">Products</a>
    <span class="bc-sep">/</span>
    @if($product->category)
        <a href="{{ route('shop.index', ['category' => $product->category->id]) }}">
            {{ $product->category->name }}
        </a>
        <span class="bc-sep">/</span>
    @endif
    <span class="bc-current">{{ Str::limit($product->title, 40) }}</span>
@endsection

@section('content')
    <div class="container" style="padding: 40px 0 60px;">

        {{-- ── PRODUCT DETAIL ── --}}
        <div class="row g-5">

            {{-- LEFT: Product Image --}}
            <div class="col-lg-5">
                <div style="border: 1px solid var(--border); border-radius: 4px; overflow: hidden;
                        background: #fff; position: relative;">

                    {{-- Badges --}}
                    <div style="position:absolute; top:14px; left:14px; z-index:2; display:flex; gap:6px;">
                        @if($product->created_at->diffInDays() < 30)
                            <span class="badge-new">New</span>
                        @endif
                    </div>

                    {{-- Main Image --}}
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->title }}"
                             style="width:100%; height:380px; object-fit:cover; display:block;">
                    @else
                        <div style="height:380px; background:linear-gradient(135deg,#1a1a2e,#16213e);
                                display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-image" style="font-size:80px; color:rgba(233,69,96,0.3);"></i>
                        </div>
                    @endif
                </div>

                {{-- Thumbnail Row (placeholder) --}}
                <div class="d-flex gap-2 mt-3">
                    @for($i = 0; $i < 4; $i++)
                        <div style="width:70px; height:70px; border:2px solid {{ $i == 0 ? 'var(--primary)' : 'var(--border)' }};
                            border-radius:3px; overflow:hidden; cursor:pointer;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <div style="width:100%; height:100%;
                                    background:linear-gradient(135deg,#1a1a2e,#16213e);
                                    display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-image" style="color:rgba(233,69,96,0.4); font-size:18px;"></i>
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            {{-- RIGHT: Product Info --}}
            <div class="col-lg-7">

                {{-- Category Tag --}}
                @if($product->category)
                    <div style="font-size:12px; color:var(--primary); font-weight:700;
                            text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                        {{ $product->category->name }}
                    </div>
                @endif

                {{-- Name --}}
                <h1 style="font-size:26px; font-weight:800; color:var(--navy);
                       line-height:1.3; margin-bottom:14px;">
                    {{ $product->title }}
                </h1>

                {{-- Stars + Review --}}
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                    <span style="font-size:13px; color:#999;">
                    3 Review(s) /
                    <a href="#reviews" style="color:var(--primary);">Add Review</a>
                </span>
                </div>

                {{-- Price --}}
                {{-- Price --}}
                <div style="margin-bottom:20px;">
                    @if($product->discount > 0)
                        <span style="font-size:32px; font-weight:900; color:var(--primary);">
            ${{ number_format($product->getDiscountedPrice(), 2) }}
        </span>
                        <span style="font-size:18px; color:#999; text-decoration:line-through; margin-left:8px;">
            ${{ number_format($product->price, 2) }}
        </span>
                        <span style="background:var(--primary); color:#fff; font-size:13px;
                     font-weight:700; padding:4px 10px; border-radius:3px; margin-left:8px;">
            -{{ $product->discount }}% OFF
        </span>
                    @else
                        <span style="font-size:32px; font-weight:900; color:var(--primary);">
            ${{ number_format($product->price, 2) }}
        </span>
                    @endif
                </div>

                {{-- Divider --}}
                <hr style="border-color:var(--border); margin-bottom:20px;">

                {{-- Availability + Brand --}}
                <div class="d-flex flex-column gap-2 mb-4" style="font-size:14px;">
                    <div>
                        <span style="color:#999; width:110px; display:inline-block;">Availability:</span>
                        <span style="color:#2ecc71; font-weight:600;">
                        <i class="fas fa-check-circle me-1"></i> In Stock
                    </span>
                    </div>
                    <div>
                        <span style="color:#999; width:110px; display:inline-block;">Brand:</span>
                        <span style="font-weight:600; color:var(--navy);">{{ $product->brand ?? 'E-Mart' }}</span>
                    </div>
                    @if($product->category)
                        <div>
                            <span style="color:#999; width:110px; display:inline-block;">Category:</span>
                            <a href="{{ route('shop.index', ['category' => $product->category->id]) }}"
                               style="color:var(--primary); font-weight:600;">
                                {{ $product->category->name }}
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Short Description --}}
                @if($product->description)
                    <p style="font-size:14px; color:#666; line-height:1.8; margin-bottom:24px;">
                        {{ Str::limit($product->description, 150) }}
                    </p>
                @endif

                {{-- Add to Cart Form --}}
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf

                    {{-- Quantity --}}
                    <div class="d-flex align-items-center gap-3 mb-4">
                    <span style="font-size:13px; font-weight:700; color:var(--navy);
                                 text-transform:uppercase; letter-spacing:0.5px; width:60px;">
                        QTY:
                    </span>
                        <div style="display:flex; border:2px solid var(--border);
                                border-radius:3px; overflow:hidden; height:42px;">
                            <button type="button" onclick="changeQty(-1)"
                                    style="background:#f5f5f5; border:none; padding:0 14px;
                                       font-size:16px; cursor:pointer; font-weight:700;">−</button>
                            <input type="number" name="quantity" id="qty-input" value="1" min="1"
                                   style="width:60px; border:none; text-align:center;
                                      font-size:15px; font-weight:700; outline:none;">
                            <button type="button" onclick="changeQty(1)"
                                    style="background:#f5f5f5; border:none; padding:0 14px;
                                       font-size:16px; cursor:pointer; font-weight:700;">+</button>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-3 flex-wrap align-items-center">
                        <button type="submit" class="btn-emart"
                                style="border-radius:3px; padding:13px 32px; font-size:14px;">
                            <i class="fas fa-cart-plus"></i> ADD TO CART
                        </button>
                        <a href="{{ route('checkout.index') }}"
                           class="btn-emart-outline"
                           style="border-radius:3px; padding:13px 32px; font-size:14px;">
                            BUY NOW
                        </a>

                        {{-- Icon Buttons --}}
                        <button type="button"
                                style="width:44px; height:44px; border:2px solid var(--border);
                                   background:#fff; border-radius:3px; cursor:pointer;
                                   font-size:16px; color:#999; transition:all 0.2s;"
                                onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                                onmouseout="this.style.borderColor='var(--border)';this.style.color='#999'"
                                title="Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <button type="button"
                                style="width:44px; height:44px; border:2px solid var(--border);
                                   background:#fff; border-radius:3px; cursor:pointer;
                                   font-size:16px; color:#999; transition:all 0.2s;"
                                onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                                onmouseout="this.style.borderColor='var(--border)';this.style.color='#999'"
                                title="Share">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        {{-- ── TABS: Description / Details / Reviews ── --}}
        <div style="margin-top: 60px;">

            {{-- Tab Headers --}}
            <div style="border-bottom: 2px solid var(--border); margin-bottom:0;">
                <div class="d-flex gap-0" id="product-tabs">
                    <button class="tab-btn active-tab" onclick="switchTab('description', this)"
                            style="padding:13px 28px; border:none; background:transparent;
                               font-size:13px; font-weight:700; cursor:pointer;
                               text-transform:uppercase; letter-spacing:0.5px;
                               color:var(--primary); border-bottom:3px solid var(--primary);
                               margin-bottom:-2px;">
                        Description
                    </button>
                    <button class="tab-btn" onclick="switchTab('details', this)"
                            style="padding:13px 28px; border:none; background:transparent;
                               font-size:13px; font-weight:700; cursor:pointer;
                               text-transform:uppercase; letter-spacing:0.5px;
                               color:#999; border-bottom:3px solid transparent;
                               margin-bottom:-2px;">
                        Details
                    </button>
                    <button class="tab-btn" onclick="switchTab('reviews', this)"
                            style="padding:13px 28px; border:none; background:transparent;
                               font-size:13px; font-weight:700; cursor:pointer;
                               text-transform:uppercase; letter-spacing:0.5px;
                               color:#999; border-bottom:3px solid transparent;
                               margin-bottom:-2px;">
                        Reviews (3)
                    </button>
                </div>
            </div>

            {{-- Tab Content --}}
            <div style="background:#fff; border:1px solid var(--border);
                    border-top:none; padding:30px;">

                {{-- Description --}}
                <div id="tab-description">
                    @if($product->description)
                        <p style="font-size:14px; line-height:1.9; color:#555;">
                            {{ $product->description }}
                        </p>
                    @else
                        <p style="color:#999; font-size:14px;">No description available.</p>
                    @endif
                </div>

                {{-- Details --}}
                <div id="tab-details" style="display:none;">
                    <table style="width:100%; font-size:14px; border-collapse:collapse;">
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:12px 16px; color:#999; width:160px;">Product Name</td>
                            <td style="padding:12px 16px; font-weight:600; color:var(--navy);">{{ $product->title }}</td>
                        </tr>
                        @if($product->category)
                            <tr style="border-bottom:1px solid var(--border); background:#fafafa;">
                                <td style="padding:12px 16px; color:#999;">Category</td>
                                <td style="padding:12px 16px; font-weight:600; color:var(--navy);">{{ $product->category->name }}</td>
                            </tr>
                        @endif
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:12px 16px; color:#999;">Price</td>
                            <td style="padding:12px 16px; font-weight:600; color:var(--primary);">${{ number_format($product->price, 2) }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border); background:#fafafa;">
                            <td style="padding:12px 16px; color:#999;">Availability</td>
                            <td style="padding:12px 16px; font-weight:600; color:#2ecc71;">In Stock</td>
                        </tr>
                        <tr>
                            <td style="padding:12px 16px; color:#999;">Brand</td>
                            <td style="padding:12px 16px; font-weight:600; color:var(--navy);">{{ $product->brand ?? 'E-Mart' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Reviews --}}
                <div id="tab-reviews" style="display:none;">
                    <p style="font-size:14px; color:#999;">No reviews yet. Be the first to review this product!</p>
                </div>

            </div>
        </div>

        {{-- ── RELATED PRODUCTS ── --}}
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div style="margin-top: 60px;">
                <div class="section-title">Related Products</div>
                <div class="section-underline"></div>
                <div class="row g-3">
                    @foreach($relatedProducts as $related)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="product-card">
                                <div class="prod-img-wrap">
                                    <a href="{{ route('shop.show', $related->id) }}">
                                        @if($related->image)
                                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                                        @else
                                            <div style="height:220px; background:linear-gradient(135deg,#1a1a2e,#16213e);
                                            display:flex; align-items:center; justify-content:center;">
                                                <i class="fas fa-image" style="font-size:40px; color:rgba(233,69,96,0.4);"></i>
                                            </div>
                                        @endif
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="prod-name">
                                        <a href="{{ route('shop.show', $related->id) }}" style="color:inherit;">
                                            {{ $related->name }}
                                        </a>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <span class="prod-price">${{ number_format($related->price, 2) }}</span>
                                        <a href="{{ route('shop.show', $related->id) }}"
                                           class="btn-emart" style="padding:6px 12px; font-size:12px; border-radius:3px;">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
@endsection

@section('scripts')
    <script>
        // Quantity buttons
        function changeQty(change) {
            const input = document.getElementById('qty-input');
            const newVal = Math.max(1, parseInt(input.value) + change);
            input.value = newVal;
        }

        // Tab switching
        function switchTab(tab, btn) {
            // Hide all tabs
            document.getElementById('tab-description').style.display = 'none';
            document.getElementById('tab-details').style.display     = 'none';
            document.getElementById('tab-reviews').style.display     = 'none';

            // Reset all buttons
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.style.color = '#999';
                b.style.borderBottomColor = 'transparent';
            });

            // Show selected tab
            document.getElementById('tab-' + tab).style.display = 'block';
            btn.style.color = 'var(--primary)';
            btn.style.borderBottomColor = 'var(--primary)';
        }
    </script>
@endsection
