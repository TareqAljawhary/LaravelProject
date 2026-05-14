@extends('layouts.shop')

@section('title', 'Shopping Cart')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Shopping Cart</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(count($cartItems) > 0)
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cartItems as $id => $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item['image'])
                                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                                         width="60" class="me-3 rounded">
                                                @endif
                                                {{ $item['title'] }}
                                            </div>
                                        </td>
                                        <td>${{ $item['price'] }}</td>
                                        <td>
                                            <form action="/cart/update/{{ $id }}" method="POST">
                                                @csrf
                                                <div class="d-flex align-items-center">
                                                    <input type="number" name="quantity"
                                                           value="{{ $item['quantity'] }}"
                                                           min="1" class="form-control" style="width: 70px;">
                                                    <button type="submit" class="btn btn-sm btn-secondary ms-2">
                                                        Update
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>${{ $item['price'] * $item['quantity'] }}</td>
                                        <td>
                                            <a href="/cart/remove/{{ $id }}" class="btn btn-danger btn-sm">
                                                Remove
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mt-2">
                        <a href="/cart/clear" class="btn btn-warning">Clear Cart</a>
                        <a href="/shop" class="btn btn-secondary">Continue Shopping</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Total:</span>
                                <strong class="text-primary">${{ $total }}</strong>
                            </div>
                            <a href="/checkout" class="btn btn-primary w-100">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-3"></i>
                <h4>Your cart is empty!</h4>
                <a href="/shop" class="btn btn-primary mt-3">Start Shopping</a>
            </div>
        @endif
    </div>
@endsection
