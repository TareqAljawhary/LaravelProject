@extends('layouts.app')

@section('title', 'Products')

@section('content')

    <div class="page-header">
        <div>
            <h4>Products</h4>
            <div class="page-header-line"></div>
        </div>
        <a href="{{ route('admin.product.create') }}" class="btn-emart">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h6><i class="fas fa-box me-2" style="color:var(--primary);"></i> Products List</h6>
            <span style="font-size:12px; color:var(--muted);">
            Total: {{ $products->count() }} products
        </span>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td style="color:var(--muted); font-weight:600;">
                            #{{ $product->id }}
                        </td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     style="width:48px; height:48px; object-fit:cover;
                                        border-radius:4px; border:1px solid var(--border);">
                            @else
                                <div style="width:48px; height:48px; background:var(--bg);
                                        border-radius:4px; display:flex; align-items:center;
                                        justify-content:center; border:1px solid var(--border);">
                                    <i class="fas fa-image" style="color:#ccc;"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:700; color:var(--navy);">{{ $product->title }}</div>
                            @if($product->keywords)
                                <div style="font-size:11px; color:var(--muted);">{{ Str::limit($product->keywords, 30) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($product->category)
                                <span style="font-size:12px; background:rgba(233,69,96,0.08);
                                         color:var(--primary); padding:3px 8px; border-radius:3px;
                                         font-weight:600;">
                                {{ $product->category->name }}
                            </span>
                            @else
                                <span style="color:var(--muted); font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:700; color:var(--navy);">
                                ${{ number_format($product->price, 2) }}
                            </div>
                            @if($product->discount > 0)
                                <div style="font-size:11px; color:var(--primary);">
                                    -{{ $product->discount }}% OFF
                                </div>
                            @endif
                        </td>
                        <td>
                        <span style="font-weight:700;
                            color: {{ $product->stock <= $product->minstock ? '#e74c3c' : 'var(--navy)' }};">
                            {{ $product->stock }}
                        </span>
                            @if($product->stock <= $product->minstock)
                                <div style="font-size:10px; color:#e74c3c;">Low Stock</div>
                            @endif
                        </td>
                        <td>
                            @if($product->discount > 0)
                                <span style="background:rgba(233,69,96,0.1); color:var(--primary);
                                         font-size:11px; font-weight:700; padding:3px 8px;
                                         border-radius:3px;">
                                {{ $product->discount }}%
                            </span>
                            @else
                                <span style="color:var(--muted); font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($product->status)
                                <span class="badge-active">Active</span>
                            @else
                                <span class="badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.product.show', $product->id) }}"
                                   class="btn-show">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.product.edit', $product->id) }}"
                                   class="btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.product.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:40px; color:var(--muted);">
                            <i class="fas fa-box-open fa-2x mb-2" style="color:#ddd; display:block;"></i>
                            No products found.
                            <a href="{{ route('admin.product.create') }}"
                               style="color:var(--primary); font-weight:600;">Add one now</a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
