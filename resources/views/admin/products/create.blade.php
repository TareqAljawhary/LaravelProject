@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h3>Add Product</h3>
            </div>
            <div class="col text-end">
                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products.form')
            <button type="submit" class="btn btn-primary">Save Product</button>
        </form>
    </div>
@endsection
