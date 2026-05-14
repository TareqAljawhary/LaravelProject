@extends('layouts.shop')

@section('title', 'Order Confirmed')

@section('content')
    <div class="container mt-4">
        <div class="text-center mb-5">
            <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
            <h2>Order Placed Successfully!</h2>
            <p class="lead">Thank you for your order. Your order number is <strong>#{{ $order->id }}</strong></p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Order Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6>Delivery Information</h6>
                                <p class="mb-1"><strong>Name:</strong> {{ $order->name }}</p>
                                <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                                <p class="mb-1"><strong>Phone:</strong> {{ $order->phone }}</p>
                                <p class="mb-1"><strong>Address:</strong> {{ $order->address }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Order Status</h6>
                                <span class="badge bg-warning fs-6">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_title }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ $item->price }}</td>
                                    <td>${{ $item->price * $item->quantity }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="3">Total</th>
                                <th class="text-primary">${{ $order->total }}</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="/" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
@endsection
