@extends('layouts.shop')

@section('title', 'Checkout')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <a href="{{ route('cart.index') }}">Cart</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">Checkout</span>
@endsection

@section('content')
    <div class="container" style="padding: 40px 0 60px;">

        <div class="section-title">Checkout</div>
        <div class="section-underline"></div>

        @if($errors->any())
            <div style="background:#f8d7da; border:1px solid #f5c6cb; color:#721c24;
                    padding:14px 18px; border-radius:3px; margin-bottom:24px; font-size:14px;">
                <i class="fas fa-exclamation-circle me-2"></i>
                Please fix the following errors:
                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row g-4">

                {{-- ── LEFT: BILLING DETAILS ── --}}
                <div class="col-lg-7">
                    <div style="border:1px solid var(--border); border-radius:4px; overflow:hidden;">

                        {{-- Header --}}
                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                                font-size:13px; font-weight:700;
                                text-transform:uppercase; letter-spacing:1px;">
                            <i class="fas fa-user me-2"></i> Billing Details
                        </div>

                        <div style="padding:28px; background:#fff;">

                            {{-- Name --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        First Name <span style="color:var(--primary);">*</span>
                                    </label>
                                    <input type="text" name="first_name"
                                           value="{{ old('first_name', Auth::user()->name ?? '') }}"
                                           placeholder="John"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        Last Name <span style="color:var(--primary);">*</span>
                                    </label>
                                    <input type="text" name="last_name"
                                           value="{{ old('last_name') }}"
                                           placeholder="Doe"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                            </div>

                            {{-- Email + Phone --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        Email Address <span style="color:var(--primary);">*</span>
                                    </label>
                                    <input type="email" name="email"
                                           value="{{ old('email', Auth::user()->email ?? '') }}"
                                           placeholder="john@example.com"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        Phone Number
                                    </label>
                                    <input type="text" name="phone"
                                           value="{{ old('phone') }}"
                                           placeholder="+1 234 567 8900"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="mb-3">
                                <label style="font-size:13px; font-weight:700;
                                          color:var(--navy); margin-bottom:6px; display:block;">
                                    Street Address <span style="color:var(--primary);">*</span>
                                </label>
                                <input type="text" name="address"
                                       value="{{ old('address') }}"
                                       placeholder="123 Main Street"
                                       style="width:100%; border:2px solid var(--border);
                                          padding:11px 14px; font-size:13px; outline:none;
                                          border-radius:3px; transition:border-color 0.2s;"
                                       onfocus="this.style.borderColor='var(--primary)'"
                                       onblur="this.style.borderColor='var(--border)'">
                            </div>

                            {{-- City + State --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        City <span style="color:var(--primary);">*</span>
                                    </label>
                                    <input type="text" name="city"
                                           value="{{ old('city') }}"
                                           placeholder="New York"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                                <div class="col-md-4">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        State
                                    </label>
                                    <input type="text" name="state"
                                           value="{{ old('state') }}"
                                           placeholder="NY"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                                <div class="col-md-4">
                                    <label style="font-size:13px; font-weight:700;
                                              color:var(--navy); margin-bottom:6px; display:block;">
                                        ZIP Code
                                    </label>
                                    <input type="text" name="zip"
                                           value="{{ old('zip') }}"
                                           placeholder="10001"
                                           style="width:100%; border:2px solid var(--border);
                                              padding:11px 14px; font-size:13px; outline:none;
                                              border-radius:3px; transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                            </div>

                            {{-- Country --}}
                            <div class="mb-3">
                                <label style="font-size:13px; font-weight:700;
                                          color:var(--navy); margin-bottom:6px; display:block;">
                                    Country <span style="color:var(--primary);">*</span>
                                </label>
                                <select name="country"
                                        style="width:100%; border:2px solid var(--border);
                                           padding:11px 14px; font-size:13px; outline:none;
                                           border-radius:3px; cursor:pointer;
                                           transition:border-color 0.2s; background:#fff;"
                                        onfocus="this.style.borderColor='var(--primary)'"
                                        onblur="this.style.borderColor='var(--border)'">
                                    <option value="">Select Country...</option>
                                    <option value="US">United States</option>
                                    <option value="TR">Turkey</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="CA">Canada</option>
                                    <option value="AU">Australia</option>
                                </select>
                            </div>

                            {{-- Order Notes --}}
                            <div class="mb-0">
                                <label style="font-size:13px; font-weight:700;
                                          color:var(--navy); margin-bottom:6px; display:block;">
                                    Order Notes <span style="color:#bbb; font-weight:400;">(optional)</span>
                                </label>
                                <textarea name="notes" rows="3"
                                          placeholder="Special instructions for your order..."
                                          style="width:100%; border:2px solid var(--border);
                                             padding:11px 14px; font-size:13px; outline:none;
                                             border-radius:3px; resize:vertical;
                                             transition:border-color 0.2s;"
                                          onfocus="this.style.borderColor='var(--primary)'"
                                          onblur="this.style.borderColor='var(--border)'">{{ old('notes') }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div style="border:1px solid var(--border); border-radius:4px;
                            overflow:hidden; margin-top:24px;">
                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                                font-size:13px; font-weight:700;
                                text-transform:uppercase; letter-spacing:1px;">
                            <i class="fas fa-credit-card me-2"></i> Payment Method
                        </div>
                        <div style="padding:24px; background:#fff;">

                            @foreach(['cod' => ['icon' => 'fas fa-money-bill-wave', 'label' => 'Cash on Delivery', 'desc' => 'Pay when your order arrives'],
                                      'bank' => ['icon' => 'fas fa-university', 'label' => 'Bank Transfer', 'desc' => 'Direct bank transfer payment']] as $val => $method)
                                <label style="display:flex; align-items:center; gap:14px;
                                      padding:14px 16px; border:2px solid var(--border);
                                      border-radius:3px; cursor:pointer; margin-bottom:10px;
                                      transition:border-color 0.2s;"
                                       onmouseover="this.style.borderColor='var(--primary)'"
                                       onmouseout="this.style.borderColor=this.querySelector('input').checked ? 'var(--primary)' : 'var(--border)'">
                                    <input type="radio" name="payment_method" value="{{ $val }}"
                                           {{ $val === 'cod' ? 'checked' : '' }}
                                           style="accent-color:var(--primary); width:16px; height:16px;">
                                    <i class="{{ $method['icon'] }}"
                                       style="font-size:20px; color:var(--primary); width:24px;"></i>
                                    <div>
                                        <div style="font-size:14px; font-weight:700; color:var(--navy);">
                                            {{ $method['label'] }}
                                        </div>
                                        <div style="font-size:12px; color:#999;">{{ $method['desc'] }}</div>
                                    </div>
                                </label>
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- ── RIGHT: ORDER SUMMARY ── --}}
                <div class="col-lg-5">
                    <div style="border:1px solid var(--border); border-radius:4px;
                            overflow:hidden; position:sticky; top:20px;">

                        <div style="background:var(--navy); color:#fff; padding:14px 20px;
                                font-size:13px; font-weight:700;
                                text-transform:uppercase; letter-spacing:1px;">
                            <i class="fas fa-shopping-bag me-2"></i> Your Order
                        </div>

                        <div style="background:#fff;">

                            {{-- Items --}}
                            @php
                                $cart = session('cart', []);
                                $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                                $shipping = $subtotal >= 50 ? 0 : 9.99;
                                $total = $subtotal + $shipping;
                            @endphp

                            {{-- Header Row --}}
                            <div class="d-flex justify-content-between"
                                 style="padding:12px 20px; background:#f8f8f8;
                                    border-bottom:1px solid var(--border);
                                    font-size:12px; font-weight:700;
                                    text-transform:uppercase; color:#999;">
                                <span>Product</span>
                                <span>Subtotal</span>
                            </div>

                            {{-- Item Rows --}}
                            @foreach($cart as $id => $item)
                                <div class="d-flex justify-content-between align-items-center"
                                     style="padding:14px 20px; border-bottom:1px solid var(--border);">
                                    <div style="font-size:13px; color:var(--text); flex:1; padding-right:10px;">
                                        {{ $item['title'] }}                                        <span style="color:var(--primary); font-weight:700;">
                                    × {{ $item['quantity'] }}
                                </span>
                                    </div>
                                    <div style="font-size:13px; font-weight:700; color:var(--navy); white-space:nowrap;">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>
                                </div>
                            @endforeach

                            {{-- Subtotal --}}
                            <div class="d-flex justify-content-between"
                                 style="padding:12px 20px; border-bottom:1px solid var(--border);">
                                <span style="font-size:13px; color:#777;">Subtotal</span>
                                <span style="font-size:13px; font-weight:700; color:var(--navy);">
                                ${{ number_format($subtotal, 2) }}
                            </span>
                            </div>

                            {{-- Shipping --}}
                            <div class="d-flex justify-content-between"
                                 style="padding:12px 20px; border-bottom:2px solid var(--border);">
                                <span style="font-size:13px; color:#777;">Shipping</span>
                                <span style="font-size:13px; font-weight:700;
                                        color:{{ $shipping == 0 ? '#2ecc71' : 'var(--navy)' }};">
                                {{ $shipping == 0 ? 'FREE' : '$'.number_format($shipping, 2) }}
                            </span>
                            </div>

                            {{-- Total --}}
                            <div class="d-flex justify-content-between"
                                 style="padding:16px 20px; border-bottom:1px solid var(--border);">
                                <span style="font-size:16px; font-weight:800; color:var(--navy);">Total</span>
                                <span style="font-size:18px; font-weight:900; color:var(--primary);">
                                ${{ number_format($total, 2) }}
                            </span>
                            </div>

                            {{-- Place Order --}}
                            <div style="padding:20px;">
                                <button type="submit" class="btn-emart w-100"
                                        style="border-radius:3px; justify-content:center;
                                           padding:15px; font-size:15px; display:flex;">
                                    <i class="fas fa-check-circle me-2"></i> PLACE ORDER
                                </button>
                                <div class="text-center mt-3">
                                    <i class="fas fa-lock me-1" style="color:#bbb; font-size:12px;"></i>
                                    <span style="font-size:12px; color:#bbb;">
                                    Your order is safe & encrypted
                                </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection
