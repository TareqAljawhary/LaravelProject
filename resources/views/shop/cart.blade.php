@extends('layouts.shop')

@section('title', 'My Cart')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">Shopping Cart</span>
@endsection

@section('content')
    <div class="container" style="padding: 40px 0 60px;">

        <div class="section-title">Shopping Cart</div>
        <div class="section-underline"></div>

        @if(session('success'))
            <div style="background:#d4edda; border:1px solid #c3e6cb; color:#155724;
                    padding:12px 18px; border-radius:3px; margin-bottom:20px; font-size:14px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @php $cart = session('cart', []); @endphp

        @if(count($cart) > 0)
            <div class="row g-4">

                {{-- ── CART TABLE ── --}}
                <div class="col-lg-8">
                    <div style="border:1px solid var(--border); border-radius:4px; overflow:hidden;">

                        {{-- Table Header --}}
                        <div style="background:var(--navy); color:#fff; padding:14px 20px;">
                            <div class="row" style="font-size:12px; font-weight:700;
                                           text-transform:uppercase; letter-spacing:1px;">
                                <div class="col-5">Product</div>
                                <div class="col-2 text-center">Price</div>
                                <div class="col-3 text-center">Quantity</div>
                                <div class="col-2 text-center">Total</div>
                            </div>
                        </div>

                        {{-- Cart Items --}}
                        @foreach($cart as $id => $item)
                            <div style="padding:20px; border-bottom:1px solid var(--border);
                            background:#fff; transition:background 0.2s;"
                                 onmouseover="this.style.background='#fafafa'"
                                 onmouseout="this.style.background='#fff'">
                                <div class="row align-items-center">

                                    {{-- Product Info --}}
                                    <div class="col-5">
                                        <div class="d-flex align-items-center gap-3">
                                            {{-- Image --}}
                                            <div style="width:75px; height:75px; flex-shrink:0;
                                            border:1px solid var(--border); border-radius:3px;
                                            overflow:hidden; background:#f8f8f8;">
                                                @if(isset($item['image']) && $item['image'])
                                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                                         style="width:100%; height:100%; object-fit:cover;">
                                                @else
                                                    <div style="width:100%; height:100%;
                                                    background:linear-gradient(135deg,#1a1a2e,#16213e);
                                                    display:flex; align-items:center; justify-content:center;">
                                                        <i class="fas fa-image"
                                                           style="color:rgba(233,69,96,0.4); font-size:20px;"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            {{-- Name + Remove --}}
                                            <div>
                                                <div style="font-size:14px; font-weight:600; color:var(--navy);
                                                margin-bottom:6px; line-height:1.4;">
                                                    {{ $item['title'] }}
                                                </div>
                                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                            style="background:none; border:none; padding:0;
                                                       font-size:12px; color:#999; cursor:pointer;
                                                       transition:color 0.2s;"
                                                            onmouseover="this.style.color='var(--primary)'"
                                                            onmouseout="this.style.color='#999'">
                                                        <i class="fas fa-times me-1"></i> Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Price --}}
                                    <div class="col-2 text-center">
                            <span style="font-size:14px; font-weight:600; color:var(--navy);">
                                ${{ number_format($item['price'], 2) }}
                            </span>
                                    </div>

                                    {{-- Quantity --}}
                                    <div class="col-3 text-center">
                                        <form action="{{ route('cart.update', $id) }}" method="POST"
                                              class="d-flex align-items-center justify-content-center">
                                            @csrf @method('PATCH')
                                            <div style="display:flex; border:2px solid var(--border);
                                            border-radius:3px; overflow:hidden; height:38px;">
                                                <button type="button"
                                                        onclick="this.closest('form').querySelector('input').stepDown(); this.closest('form').submit()"
                                                        style="background:#f5f5f5; border:none; padding:0 11px;
                                                   font-size:15px; cursor:pointer; font-weight:700;">−</button>
                                                <input type="number" name="quantity"
                                                       value="{{ $item['quantity'] }}" min="1"
                                                       style="width:48px; border:none; text-align:center;
                                                  font-size:14px; font-weight:700; outline:none;">
                                                <button type="button"
                                                        onclick="this.closest('form').querySelector('input').stepUp(); this.closest('form').submit()"
                                                        style="background:#f5f5f5; border:none; padding:0 11px;
                                                   font-size:15px; cursor:pointer; font-weight:700;">+</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Line Total --}}
                                    <div class="col-2 text-center">
                            <span style="font-size:15px; font-weight:700; color:var(--primary);">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </span>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- Cart Actions --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('shop.index') }}"
                           style="font-size:13px; color:var(--navy); font-weight:600;
                          display:flex; align-items:center; gap:6px;">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="background:none; border:1px solid var(--border);
                                   padding:9px 18px; font-size:13px; cursor:pointer;
                                   border-radius:3px; color:#999; transition:all 0.2s;"
                                    onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                                    onmouseout="this.style.borderColor='var(--border)';this.style.color='#999'">
                                <i class="fas fa-trash me-1"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>

                {{-- ── ORDER SUMMARY ── --}}
                <div class="col-lg-4">
                    <div style="border:1px solid var(--border); border-radius:4px; overflow:hidden;">

                        {{-- Header --}}
                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                            font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:1px;">
                            Order Summary
                        </div>

                        <div style="padding:24px; background:#fff;">

                            {{-- Subtotal --}}
                            @php
                                $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                                $shipping = $subtotal >= 50 ? 0 : 9.99;
                                $total    = $subtotal + $shipping;
                            @endphp

                            <div class="d-flex justify-content-between mb-3"
                                 style="font-size:14px; padding-bottom:12px; border-bottom:1px solid var(--border);">
                        <span style="color:#777;">Subtotal
                            <span style="color:#bbb; font-size:12px;">
                                ({{ collect($cart)->sum('quantity') }} items)
                            </span>
                        </span>
                                <span style="font-weight:700; color:var(--navy);">
                            ${{ number_format($subtotal, 2) }}
                        </span>
                            </div>

                            <div class="d-flex justify-content-between mb-3"
                                 style="font-size:14px; padding-bottom:12px; border-bottom:1px solid var(--border);">
                                <span style="color:#777;">Shipping</span>
                                <span style="font-weight:700; color:{{ $shipping == 0 ? '#2ecc71' : 'var(--navy)' }};">
                            {{ $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) }}
                        </span>
                            </div>

                            @if($shipping > 0)
                                <div style="background:#fff8f8; border:1px dashed var(--primary);
                                padding:10px 14px; border-radius:3px; margin-bottom:16px;
                                font-size:12px; color:var(--primary);">
                                    <i class="fas fa-truck me-1"></i>
                                    Add ${{ number_format(50 - $subtotal, 2) }} more for <strong>FREE shipping!</strong>
                                </div>
                            @endif

                            {{-- Total --}}
                            <div class="d-flex justify-content-between mb-4"
                                 style="font-size:17px; font-weight:800; color:var(--navy);">
                                <span>Total</span>
                                <span style="color:var(--primary);">${{ number_format($total, 2) }}</span>
                            </div>

                            {{-- Checkout Button --}}
                            <a href="{{ route('checkout.index') }}" class="btn-emart w-100"
                               style="border-radius:3px; justify-content:center;
                              padding:14px; font-size:14px; display:flex;">
                                <i class="fas fa-lock me-2"></i> PROCEED TO CHECKOUT
                            </a>

                            {{-- Payment Icons --}}
                            <div class="text-center mt-3">
                                <div style="font-size:11px; color:#bbb; margin-bottom:8px;">
                                    Secure & Encrypted Payment
                                </div>
                                <div style="display:flex; justify-content:center; gap:8px;">
                                    <i class="fab fa-cc-visa"      style="font-size:24px; color:#1a1f71;"></i>
                                    <i class="fab fa-cc-mastercard"style="font-size:24px; color:#eb001b;"></i>
                                    <i class="fab fa-cc-paypal"    style="font-size:24px; color:#003087;"></i>
                                    <i class="fab fa-cc-amex"      style="font-size:24px; color:#2e77bc;"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        @else
            {{-- Empty Cart --}}
            <div style="text-align:center; padding:80px 0;">
                <div style="width:100px; height:100px; background:rgba(233,69,96,0.08);
                    border-radius:50%; display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px;">
                    <i class="fas fa-shopping-cart"
                       style="font-size:42px; color:rgba(233,69,96,0.4);"></i>
                </div>
                <h4 style="font-weight:800; color:var(--navy); margin-bottom:10px;">
                    Your cart is empty
                </h4>
                <p style="color:#999; font-size:14px; margin-bottom:28px;">
                    Looks like you haven't added anything yet.
                </p>
                <a href="{{ route('shop.index') }}" class="btn-emart"
                   style="border-radius:3px; padding:13px 36px; font-size:14px;">
                    <i class="fas fa-arrow-left me-2"></i> Start Shopping
                </a>
            </div>
        @endif

    </div>
@endsection
