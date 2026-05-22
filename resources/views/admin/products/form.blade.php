@extends('layouts.app')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')

    <div class="page-header">
        <div>
            <h4>{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h4>
            <div class="page-header-line"></div>
        </div>
        <a href="{{ route('admin.product.index') }}" class="btn-emart"
           style="background:var(--navy);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert-error-admin">
            <i class="fas fa-exclamation-circle me-2"></i>
            Please fix the following errors:
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($product) ? route('admin.product.update', $product->id) : route('admin.product.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="row g-4">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- Basic Info --}}
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h6><i class="fas fa-info-circle me-2" style="color:var(--primary);"></i> Basic Information</h6>
                    </div>
                    <div class="admin-card-body">

                        <div class="mb-3">
                            <label class="form-label-admin">Title <span style="color:var(--primary);">*</span></label>
                            <input type="text" name="title"
                                   value="{{ old('title', $product->title ?? '') }}"
                                   placeholder="Product title..."
                                   class="form-control-admin">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-admin">Brand</label>
                            <input type="text" name="brand"
                                   value="{{ old('brand', $product->brand ?? '') }}"
                                   placeholder="e.g. Apple, Samsung..."
                                   class="form-control-admin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label-admin">Keywords</label>
                            <input type="text" name="keywords"
                                   value="{{ old('keywords', $product->keywords ?? '') }}"
                                   placeholder="keyword1, keyword2..."
                                   class="form-control-admin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label-admin">Description</label>
                            <textarea name="description" rows="3"
                                      placeholder="Short description..."
                                      class="form-control-admin"
                                      style="resize:vertical;">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>

                        <div class="mb-0">
                            <label class="form-label-admin">Detail</label>
                            <textarea name="detail" rows="5"
                                      placeholder="Full product detail..."
                                      class="form-control-admin"
                                      style="resize:vertical;">{{ old('detail', $product->detail ?? '') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Image --}}
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h6><i class="fas fa-image me-2" style="color:var(--primary);"></i> Product Image</h6>
                    </div>
                    <div class="admin-card-body">
                        @if(isset($product) && $product->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     style="width:120px; height:120px; object-fit:cover;
                                        border-radius:6px; border:2px solid var(--border);">
                                <div style="font-size:12px; color:var(--muted); margin-top:6px;">
                                    Current image
                                </div>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*"
                               class="form-control-admin"
                               style="padding:8px;"
                               onchange="previewImage(this)">
                        <img id="image-preview" src="#" alt="Preview"
                             style="display:none; width:120px; height:120px;
                                object-fit:cover; border-radius:6px;
                                border:2px solid var(--primary); margin-top:10px;">
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                {{-- Category & Status --}}
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h6><i class="fas fa-cog me-2" style="color:var(--primary);"></i> Settings</h6>
                    </div>
                    <div class="admin-card-body">

                        <div class="mb-3">
                            <label class="form-label-admin">Category <span style="color:var(--primary);">*</span></label>
                            <select name="category_id" class="form-control-admin">
                                <option value="">Select Category...</option>
                                @foreach(\App\Models\Category::with('children')->whereNull('parent_id')->get() as $cat)
                                    <optgroup label="{{ $cat->name }}">
                                        @foreach($cat->children as $child)
                                            <option value="{{ $child->id }}"
                                                {{ old('category_id', $product->category_id ?? '') == $child->id ? 'selected' : '' }}>
                                                {{ $child->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} (Main)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-admin">Status</label>
                            <select name="status" class="form-control-admin">
                                <option value="1" {{ old('status', $product->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $product->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                    </div>
                </div>

                {{-- Pricing --}}
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h6><i class="fas fa-dollar-sign me-2" style="color:var(--primary);"></i> Pricing</h6>
                    </div>
                    <div class="admin-card-body">

                        <div class="mb-3">
                            <label class="form-label-admin">Price <span style="color:var(--primary);">*</span></label>
                            <div style="position:relative;">
                            <span style="position:absolute; left:12px; top:50%;
                                         transform:translateY(-50%); color:var(--muted);">$</span>
                                <input type="number" name="price" step="0.01"
                                       value="{{ old('price', $product->price ?? '') }}"
                                       placeholder="0.00"
                                       class="form-control-admin"
                                       style="padding-left:28px;">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label-admin">Discount (%)</label>
                            <div style="position:relative;">
                                <input type="number" name="discount" min="0" max="100"
                                       value="{{ old('discount', $product->discount ?? 0) }}"
                                       placeholder="0"
                                       class="form-control-admin"
                                       style="padding-right:32px;">
                                <span style="position:absolute; right:12px; top:50%;
                                         transform:translateY(-50%); color:var(--muted);">%</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Stock --}}
                <div class="admin-card mb-4">
                    <div class="admin-card-header">
                        <h6><i class="fas fa-warehouse me-2" style="color:var(--primary);"></i> Stock</h6>
                    </div>
                    <div class="admin-card-body">

                        <div class="mb-3">
                            <label class="form-label-admin">Stock Quantity</label>
                            <input type="number" name="stock" min="0"
                                   value="{{ old('stock', $product->stock ?? 0) }}"
                                   placeholder="0"
                                   class="form-control-admin">
                        </div>

                        <div class="mb-0">
                            <label class="form-label-admin">Min Stock Alert</label>
                            <input type="number" name="minstock" min="0"
                                   value="{{ old('minstock', $product->minstock ?? 0) }}"
                                   placeholder="0"
                                   class="form-control-admin">
                        </div>

                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-emart w-100"
                        style="border-radius:4px; justify-content:center;
                           padding:14px; font-size:14px; display:flex;">
                    <i class="fas fa-save me-2"></i>
                    {{ isset($product) ? 'UPDATE PRODUCT' : 'ADD PRODUCT' }}
                </button>

            </div>
        </div>
    </form>

@endsection

@section('scripts')
    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
