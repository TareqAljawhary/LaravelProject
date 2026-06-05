@extends('layouts.shop')

@section('title', 'My Orders')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">My Orders</span>
@endsection

@section('content')
    <div class="container" style="padding: 40px 0 60px;">

        <div class="section-title">My Orders</div>
        <div class="section-underline"></div>

        @if($orders->count() > 0)
            <div style="border:1px solid var(--border); border-radius:4px; overflow:hidden;">

                {{-- Table Header --}}
                <div style="background:var(--navy); color:#fff; padding:14px 20px;">
                    <div class="row" style="font-size:12px; font-weight:700;
                                   text-transform:uppercase; letter-spacing:1px;">
                        <div class="col-2">Order #</div>
                        <div class="col-2">Date</div>
                        <div class="col-3">Items</div>
                        <div class="col-2">Total</div>
                        <div class="col-2">Status</div>
                        <div class="col-1">Details</div>
                    </div>
                </div>

                {{-- Orders --}}
                @foreach($orders as $order)
                    <div style="padding:18px 20px; border-bottom:1px solid var(--border);
                    background:#fff; transition:background 0.2s;"
                         onmouseover="this.style.background='#fafafa'"
                         onmouseout="this.style.background='#fff'">
                        <div class="row align-items-center">

                            {{-- Order Number --}}
                            <div class="col-2">
                    <span style="font-weight:800; color:var(--primary); font-size:14px;">
                        #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                            </div>

                            {{-- Date --}}
                            <div class="col-2">
                    <span style="font-size:13px; color:#777;">
                        {{ $order->created_at->format('d M Y') }}
                    </span>
                            </div>

                            {{-- Items --}}
                            <div class="col-3">
                                @foreach($order->items as $item)
                                    <div style="font-size:12px; color:var(--text);">
                                        {{ $item->product_title }}
                                        <span style="color:var(--primary);">× {{ $item->quantity }}</span>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Total --}}
                            <div class="col-2">
                    <span style="font-weight:700; color:var(--navy); font-size:15px;">
                        ${{ number_format($order->total, 2) }}
                    </span>
                            </div>

                            {{-- Status --}}
                            <div class="col-2">
                                @if($order->status == 'New')
                                    <span style="background:rgba(52,152,219,0.1); color:#3498db;
                                     font-size:11px; font-weight:700; padding:4px 10px;
                                     border-radius:20px; border:1px solid rgba(52,152,219,0.3);">
                            New
                        </span>
                                @elseif($order->status == 'Accepted')
                                    <span style="background:rgba(46,204,113,0.1); color:#2ecc71;
                                     font-size:11px; font-weight:700; padding:4px 10px;
                                     border-radius:20px; border:1px solid rgba(46,204,113,0.3);">
                            Accepted
                        </span>
                                @elseif($order->status == 'Onshipping')
                                    <span style="background:rgba(243,156,18,0.1); color:#f39c12;
                                     font-size:11px; font-weight:700; padding:4px 10px;
                                     border-radius:20px; border:1px solid rgba(243,156,18,0.3);">
                            On Shipping
                        </span>
                                @elseif($order->status == 'Completed')
                                    <span style="background:rgba(46,204,113,0.1); color:#2ecc71;
                                     font-size:11px; font-weight:700; padding:4px 10px;
                                     border-radius:20px; border:1px solid rgba(46,204,113,0.3);">
                            Completed
                        </span>
                                @elseif($order->status == 'Cancelled')
                                    <span style="background:rgba(231,76,60,0.1); color:#e74c3c;
                                     font-size:11px; font-weight:700; padding:4px 10px;
                                     border-radius:20px; border:1px solid rgba(231,76,60,0.3);">
                            Cancelled
                        </span>
                                @endif
                            </div>

                            {{-- Details --}}
                            <div class="col-1">
                                <a href="#" style="color:var(--primary); font-size:13px; font-weight:700;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

        @else
            {{-- Empty State --}}
            <div style="text-align:center; padding:80px 0;">
                <div style="width:100px; height:100px; background:rgba(233,69,96,0.08);
                    border-radius:50%; display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px;">
                    <i class="fas fa-shopping-bag" style="font-size:42px; color:rgba(233,69,96,0.4);"></i>
                </div>
                <h4 style="font-weight:800; color:var(--navy); margin-bottom:10px;">
                    No orders yet
                </h4>
                <p style="color:#999; font-size:14px; margin-bottom:28px;">
                    You haven't placed any orders yet.
                </p>
                <a href="{{ route('shop.index') }}" class="btn-emart"
                   style="border-radius:3px; padding:13px 36px; font-size:14px;">
                    <i class="fas fa-shopping-bag me-2"></i> Start Shopping
                </a>
            </div>
        @endif

    </div>
@endsection
