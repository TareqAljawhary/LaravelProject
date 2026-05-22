@extends('layouts.app')

@section('title', 'Categories')

@section('content')

    <div class="page-header">
        <div>
            <h4>Categories</h4>
            <div class="page-header-line"></div>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-emart">
            <i class="fas fa-plus"></i> Add Category
        </a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h6><i class="fas fa-tags me-2" style="color:var(--primary);"></i> Categories List</h6>
            <span style="font-size:12px; color:var(--muted);">
            Total: {{ $categories->count() }} categories
        </span>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Parent</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="color:var(--muted); font-weight:600;">
                            #{{ $category->id }}
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:36px; height:36px;
                                        background:rgba(233,69,96,0.1);
                                        border-radius:6px; display:flex;
                                        align-items:center; justify-content:center;">
                                    <i class="fas fa-tag" style="color:var(--primary); font-size:13px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight:700; color:var(--navy);">
                                        {{ $category->name }}
                                    </div>
                                    @if($category->children->count() > 0)
                                        <div style="font-size:11px; color:var(--muted);">
                                            {{ $category->children->count() }} subcategories
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($category->parent)
                                <span style="font-size:12px; background:rgba(52,152,219,0.08);
                                         color:#3498db; padding:3px 8px; border-radius:3px;
                                         font-weight:600;">
                                {{ $category->parent->name }}
                            </span>
                            @else
                                <span style="font-size:12px; background:rgba(46,204,113,0.08);
                                         color:#2ecc71; padding:3px 8px; border-radius:3px;
                                         font-weight:600;">
                                Main Category
                            </span>
                            @endif
                        </td>
                        <td>
                        <span style="font-weight:700; color:var(--navy);">
                            {{ $category->products->count() }}
                        </span>
                            <span style="font-size:11px; color:var(--muted);"> products</span>
                        </td>
                        <td>
                            @if($category->status)
                                <span class="badge-active">Active</span>
                            @else
                                <span class="badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.categories.show', $category->id) }}"
                                   class="btn-show">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this category?')">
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
                        <td colspan="6" style="text-align:center; padding:40px; color:var(--muted);">
                            <i class="fas fa-tags fa-2x mb-2" style="color:#ddd; display:block;"></i>
                            No categories found.
                            <a href="{{ route('admin.categories.create') }}"
                               style="color:var(--primary); font-weight:600;">Add one now</a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
