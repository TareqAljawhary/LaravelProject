@extends('layouts.shop')

@section('title', 'Order Confirmed')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <a href="{{ route('cart.index') }}">Cart</a>
    <span class="bc-sep">/</span>
    <a href="{{ route('checkout.index') }}">Checkout</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">Order Confirmation</span>
@endsection

@section('content')
    <div class="container" style="padding: 60px 0 80px;">

        {{-- ── SUCCESS BANNER ── --}}
        <div style="text-align:center; margin-bottom:50px;">
            <div style="width:90px; height:90px; background:rgba(46,204,113,0.1);
                    border-radius:50%; display:flex; align-items:center;
                    justify-content:center; margin:0 auto 20px;">
                <i class="fas fa-check-circle" style="font-size:48px; color:#2ecc71;"></i>
            </div>
            <h2 style="font-size:30px; font-weight:900; color:var(--navy); margin-bottom:10px;">
                Order Placed Successfully!
            </h2>
            <p style="font-size:15px; color:#999; max-width:480px; margin:0 auto;">
                Thank you for your purchase. Your order has been received and is being processed.
                We'll send you a confirmation email shortly.
            </p>
        </div>

        @if(isset($order))
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">

                    {{-- ── ORDER INFO ── --}}
                    <div style="border:1px solid var(--border); border-radius:4px;
                        overflow:hidden; margin-bottom:24px;">

                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                            font-size:13px; font-weight:700;
                            text-transform:uppercase; letter-spacing:1px;">
                            <i class="fas fa-receipt me-2"></i> Order Information
                        </div>

                        <div style="background:#fff; padding:24px;">
                            <div class="row g-3">
                                <div class="col-sm-3 col-6">
                                    <div style="font-size:11px; color:#999; text-transform:uppercase;
                                        letter-spacing:1px; margin-bottom:6px;">Order Number</div>
                                    <div style="font-size:15px; font-weight:800; color:var(--primary);">
                                        #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                                <div class="col-sm-3 col-6">
                                    <div style="font-size:11px; color:#999; text-transform:uppercase;
                                        letter-spacing:1px; margin-bottom:6px;">Date</div>
                                    <div style="font-size:14px; font-weight:700; color:var(--navy);">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                                <div class="col-sm-3 col-6">
                                    <div style="font-size:11px; color:#999; text-transform:uppercase;
                                        letter-spacing:1px; margin-bottom:6px;">Total</div>
                                    <div style="font-size:15px; font-weight:800; color:var(--primary);">
                                        ${{ number_format($order->total_price, 2) }}
                                    </div>
                                </div>
                                <div class="col-sm-3 col-6">
                                    <div style="font-size:11px; color:#999; text-transform:uppercase;
                                        letter-spacing:1px; margin-bottom:6px;">Status</div>
                                    <div style="display:inline-block; background:rgba(46,204,113,0.1);
                                        color:#2ecc71; font-size:12px; font-weight:700;
                                        padding:4px 12px; border-radius:20px;">
                                        {{ ucfirst($order->status) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── ORDER ITEMS ── --}}
                    <div style="border:1px solid var(--border); border-radius:4px;
                        overflow:hidden; margin-bottom:24px;">

                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                            font-size:13px; font-weight:700;
                            text-transform:uppercase; letter-spacing:1px;">
                            <i class="fas fa-box me-2"></i> Order Items
                        </div>

                        {{-- Table Header --}}
                        <div style="background:#f8f8f8; padding:12px 20px;
                            border-bottom:1px solid var(--border);">
                            <div class="row" style="font-size:12px; font-weight:700;
                                           text-transform:uppercase; color:#999;">
                                <div class="col-6">Product</div>
                                <div class="col-2 text-center">Price</div>
                                <div class="col-2 text-center">Qty</div>
                                <div class="col-2 text-center">Total</div>
                            </div>
                        </div>

                        {{-- Items --}}
                        @foreach($order->items as $item)
                            <div style="padding:16px 20px; border-bottom:1px solid var(--border); background:#fff;">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-3">
                                            <div style="width:55px; height:55px; flex-shrink:0;
                                            border:1px solid var(--border); border-radius:3px;
                                            overflow:hidden; background:#f8f8f8;">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                         style="width:100%; height:100%; object-fit:cover;">
                                                @else
                                                    <div style="width:100%; height:100%;
                                                    background:linear-gradient(135deg,#1a1a2e,#16213e);
                                                    display:flex; align-items:center; justify-content:center;">
                                                        <i class="fas fa-image"
                                                           style="color:rgba(233,69,96,0.4); font-size:16px;"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div style="font-size:13px; font-weight:600; color:var(--navy);">
                                                {{ $item->product->name ?? 'Product' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 text-center"
                                         style="font-size:13px; color:#777;">
                                        ${{ number_format($item->price, 2) }}
                                    </div>
                                    <div class="col-2 text-center"
                                         style="font-size:13px; font-weight:700; color:var(--navy);">
                                        × {{ $item->quantity }}
                                    </div>
                                    <div class="col-2 text-center"
                                         style="font-size:14px; font-weight:700; color:var(--primary);">
                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Totals --}}
                        <div style="padding:16px 20px; background:#fafafa;">
                            <div class="d-flex justify-content-end">
                                <div style="min-width:220px;">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span style="font-size:13px; color:#777;">Subtotal</span>
                                        <span style="font-size:13px; font-weight:700; color:var(--navy);">
                                    ${{ number_format($order->total_price, 2) }}
                                </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span style="font-size:13px; color:#777;">Shipping</span>
                                        <span style="font-size:13px; font-weight:700; color:#2ecc71;">FREE</span>
                                    </div>
                                    <div class="d-flex justify-content-between pt-2"
                                         style="border-top:2px solid var(--border);">
                                        <span style="font-size:15px; font-weight:800; color:var(--navy);">Total</span>
                                        <span style="font-size:16px; font-weight:900; color:var(--primary);">
                                    ${{ number_format($order->total_price, 2) }}
                                </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── SHIPPING ADDRESS ── --}}
                    @if($order->address)
                        <div style="border:1px solid var(--border); border-radius:4px;
                        overflow:hidden; margin-bottom:24px;">
                            <div style="background:var(--navy); color:#fff; padding:14px 20px;
                            font-size:13px; font-weight:700;
                            text-transform:uppercase; letter-spacing:1px;">
                                <i class="fas fa-map-marker-alt me-2"></i> Shipping Address
                            </div>
                            <div style="padding:24px; background:#fff; font-size:14px; color:#555; line-height:1.8;">
                                {{ $order->address }}
                            </div>
                        </div>
                    @endif

                    {{-- ── ACTIONS ── --}}
                    <div class="d-flex gap-3 flex-wrap justify-content-center mt-4">
                        <a href="{{ route('shop.index') }}" class="btn-emart"
                           style="border-radius:3px; padding:13px 32px; font-size:14px;">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                        <a href="{{ route('shop.home') }}" class="btn-emart-outline"
                           style="border-radius:3px; padding:13px 32px; font-size:14px;">
                            <i class="fas fa-home me-2"></i> Back to Home
                        </a>
                    </div>

                </div>
            </div>

        @else
            {{-- Fallback if no order --}}
            <div style="text-align:center; padding:40px 0;">
                <p style="color:#999; font-size:14px; margin-bottom:24px;">
                    Your order has been placed. Thank you for shopping with E-Mart!
                </p>
                <a href="{{ route('shop.index') }}" class="btn-emart"
                   style="border-radius:3px; padding:13px 32px; font-size:14px;">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
            </div>
        @endif

    </div>
@endsection
