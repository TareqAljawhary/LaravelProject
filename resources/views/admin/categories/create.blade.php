@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h3>Add Category</h3>
            </div>
            <div class="col text-end">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.categories.form')
            <button type="submit" class="btn btn-primary">Save Category</button>
        </form>
    </div>
@endsection
