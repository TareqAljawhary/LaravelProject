@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h3>Show Product</h3>
            </div>
            <div class="col text-end">
                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Back</a>
                <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <tr><th width="200">ID</th><td>{{ $product->id }}</td></tr>
                    <tr><th>Title</th><td>{{ $product->title }}</td></tr>
                    <tr><th>Keywords</th><td>{{ $product->keywords }}</td></tr>
                    <tr><th>Description</th><td>{{ $product->description }}</td></tr>
                    <tr><th>Detail</th><td>{!! $product->detail !!}</td></tr>
                    <tr><th>Price</th><td>{{ $product->price }}</td></tr>
                    <tr><th>Stock</th><td>{{ $product->stock }}</td></tr>
                    <tr><th>Min Stock</th><td>{{ $product->minstock }}</td></tr>
                    <tr><th>Discount</th><td>{{ $product->discount }}</td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($product->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Passive</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Image</th>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="150" class="img-thumbnail">
                            @else
                                No image
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
