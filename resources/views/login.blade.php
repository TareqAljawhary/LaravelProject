@extends('layouts.shop')

@section('title', 'Login')

@section('breadcrumb')
    <a href="{{ route('shop.home') }}">Home</a>
    <span class="bc-sep">/</span>
    <span class="bc-current">Login</span>
@endsection

@section('content')
    <div class="container" style="padding: 60px 0 80px;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-0" style="border:1px solid var(--border);
                                        border-radius:4px; overflow:hidden;
                                        box-shadow:0 8px 32px rgba(0,0,0,0.08);">

                    {{-- ── LEFT PANEL ── --}}
                    <div class="col-md-5 d-none d-md-flex"
                         style="background:linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
                            padding:50px 40px; flex-direction:column;
                            justify-content:center; align-items:flex-start;">

                        <div style="font-size:28px; font-weight:900; font-style:italic;
                                color:#fff; margin-bottom:6px;">
                            E-<span style="color:var(--primary);">Mart</span>
                        </div>
                        <div style="width:40px; height:3px; background:var(--primary); margin-bottom:28px;"></div>

                        <h3 style="font-size:22px; font-weight:800; color:#fff;
                               line-height:1.4; margin-bottom:16px;">
                            Welcome Back!
                        </h3>
                        <p style="font-size:13px; color:#aaa; line-height:1.9; margin-bottom:32px;">
                            Sign in to your E-Mart account to access your orders, wishlist and exclusive deals.
                        </p>

                        {{-- Features --}}
                        <div class="d-flex flex-column gap-3">
                            @foreach([
                                ['fas fa-shipping-fast', 'Track your orders'],
                                ['fas fa-tag',           'Exclusive member deals'],
                                ['fas fa-heart',         'Save to wishlist'],
                                ['fas fa-lock',          'Secure & safe shopping'],
                            ] as $feat)
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width:34px; height:34px; background:rgba(233,69,96,0.15);
                                        border-radius:50%; display:flex; align-items:center;
                                        justify-content:center; flex-shrink:0;">
                                        <i class="{{ $feat[0] }}" style="color:var(--primary); font-size:13px;"></i>
                                    </div>
                                    <span style="font-size:13px; color:#ccc;">{{ $feat[1] }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    {{-- ── RIGHT PANEL: FORM ── --}}
                    <div class="col-md-7" style="background:#fff; padding:50px 40px;">

                        <h4 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">
                            Sign In
                        </h4>
                        <p style="font-size:13px; color:#999; margin-bottom:30px;">
                            Enter your credentials to access your account
                        </p>

                        {{-- Errors --}}
                        @if($errors->any())
                            <div style="background:#f8d7da; border:1px solid #f5c6cb;
                                    color:#721c24; padding:12px 16px; border-radius:3px;
                                    margin-bottom:20px; font-size:13px;">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        {{-- Session Error --}}
                        @if(session('error'))
                            <div style="background:#f8d7da; border:1px solid #f5c6cb;
                                    color:#721c24; padding:12px 16px; border-radius:3px;
                                    margin-bottom:20px; font-size:13px;">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- Success --}}
                        @if(session('success'))
                            <div style="background:#d4edda; border:1px solid #c3e6cb;
                                    color:#155724; padding:12px 16px; border-radius:3px;
                                    margin-bottom:20px; font-size:13px;">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            {{-- Email --}}
                            <div style="margin-bottom:20px;">
                                <label style="font-size:13px; font-weight:700; color:var(--navy);
                                          margin-bottom:7px; display:block;">
                                    Email Address <span style="color:var(--primary);">*</span>
                                </label>
                                <div style="position:relative;">
                                    <i class="fas fa-envelope"
                                       style="position:absolute; left:14px; top:50%;
                                          transform:translateY(-50%);
                                          color:#bbb; font-size:14px;"></i>
                                    <input type="email" name="email"
                                           value="{{ old('email') }}"
                                           placeholder="your@email.com"
                                           required autofocus
                                           style="width:100%; border:2px solid var(--border);
                                              padding:12px 14px 12px 40px; font-size:13px;
                                              outline:none; border-radius:3px;
                                              transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                </div>
                            </div>

                            {{-- Password --}}
                            <div style="margin-bottom:24px;">
                                <label style="font-size:13px; font-weight:700; color:var(--navy);
                                          margin-bottom:7px; display:block;">
                                    Password <span style="color:var(--primary);">*</span>
                                </label>
                                <div style="position:relative;">
                                    <i class="fas fa-lock"
                                       style="position:absolute; left:14px; top:50%;
                                          transform:translateY(-50%);
                                          color:#bbb; font-size:14px;"></i>
                                    <input type="password" name="password"
                                           id="password-input"
                                           placeholder="Enter your password"
                                           required
                                           style="width:100%; border:2px solid var(--border);
                                              padding:12px 42px 12px 40px; font-size:13px;
                                              outline:none; border-radius:3px;
                                              transition:border-color 0.2s;"
                                           onfocus="this.style.borderColor='var(--primary)'"
                                           onblur="this.style.borderColor='var(--border)'">
                                    {{-- Toggle visibility --}}
                                    <button type="button" onclick="togglePassword()"
                                            style="position:absolute; right:14px; top:50%;
                                               transform:translateY(-50%);
                                               background:none; border:none; cursor:pointer;
                                               color:#bbb; font-size:14px; padding:0;"
                                            id="toggle-icon">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Remember + Forgot --}}
                            <div class="d-flex justify-content-between align-items-center mb-24"
                                 style="margin-bottom:24px;">
                                <label style="display:flex; align-items:center;
                                          gap:8px; cursor:pointer; font-size:13px; color:#777;">
                                    <input type="checkbox" name="remember"
                                           style="accent-color:var(--primary); width:15px; height:15px;">
                                    Remember me
                                </label>
                                <a href="#" style="font-size:13px; color:var(--primary); font-weight:600;">
                                    Forgot password?
                                </a>
                            </div>

                            {{-- Submit --}}
                            <button type="submit" class="btn-emart w-100"
                                    style="border-radius:3px; justify-content:center;
                                       padding:14px; font-size:14px; display:flex;">
                                <i class="fas fa-sign-in-alt me-2"></i> SIGN IN
                            </button>

                        </form>

                        {{-- Divider --}}
                        <div style="display:flex; align-items:center; gap:12px; margin:24px 0;">
                            <div style="flex:1; height:1px; background:var(--border);"></div>
                            <span style="font-size:12px; color:#bbb; text-transform:uppercase; letter-spacing:1px;">
                            or
                        </span>
                            <div style="flex:1; height:1px; background:var(--border);"></div>
                        </div>

                        {{-- Guest / Register --}}
                        <div style="text-align:center;">
                            <p style="font-size:13px; color:#999; margin-bottom:14px;">
                                Don't have an account?
                                <a href="#" style="color:var(--primary); font-weight:700;">
                                    Register here
                                </a>
                            </p>
                            <a href="{{ route('shop.home') }}"
                               style="font-size:13px; color:#aaa; display:inline-flex;
                                  align-items:center; gap:6px; transition:color 0.2s;"
                               onmouseover="this.style.color='var(--primary)'"
                               onmouseout="this.style.color='#aaa'">
                                <i class="fas fa-arrow-left"></i> Continue as guest
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function togglePassword() {
            const input = document.getElementById('password-input');
            const icon  = document.getElementById('toggle-icon').querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
@endsection
