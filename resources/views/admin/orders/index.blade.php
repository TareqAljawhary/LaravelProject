@extends('layouts.app')

@section('title', 'Orders')

@section('content')

    <div class="page-header">
        <div>
            <h4>Orders</h4>
            <div class="page-header-line"></div>
        </div>
        <div style="font-size:13px; color:var(--muted);">
            <i class="fas fa-shopping-bag me-1" style="color:var(--primary);"></i>
            Total: {{ $orders->count() }} orders
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="stat-value">
                        {{ $orders->where('status', 'pending')->count() }}
                    </div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <div class="stat-value">
                        {{ $orders->where('status', 'processing')->count() }}
                    </div>
                    <div class="stat-label">Processing</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="stat-value">
                        {{ $orders->where('status', 'completed')->count() }}
                    </div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div>
                    <div class="stat-value">
                        ${{ number_format($orders->sum('total_price'), 2) }}
                    </div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h6><i class="fas fa-shopping-bag me-2" style="color:var(--primary);"></i> Orders List</h6>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                        <span style="font-weight:800; color:var(--primary);">
                            #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:34px; height:34px;
                                        background:var(--navy); border-radius:50%;
                                        display:flex; align-items:center;
                                        justify-content:center; color:#fff;
                                        font-size:12px; font-weight:700; flex-shrink:0;">
                                    {{ strtoupper(substr($order->first_name ?? 'U', 0, 1)) }}
                                </div>
                                <div style="font-weight:700; color:var(--navy);">
                                    {{ $order->first_name }} {{ $order->last_name }}
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--muted); font-size:12px;">
                            {{ $order->email }}
                        </td>
                        <td style="color:var(--muted); font-size:12px;">
                            {{ $order->phone ?? '—' }}
                        </td>
                        <td>
                        <span style="font-weight:800; color:var(--navy);">
                            ${{ number_format($order->total_price, 2) }}
                        </span>
                        </td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge-pending">Pending</span>
                            @elseif($order->status == 'processing')
                                <span style="background:rgba(52,152,219,0.1); color:#3498db;
                                         font-size:11px; font-weight:700; padding:4px 10px;
                                         border-radius:20px; border:1px solid rgba(52,152,219,0.3);">
                                Processing
                            </span>
                            @elseif($order->status == 'completed')
                                <span class="badge-completed">Completed</span>
                            @else
                                <span class="badge-inactive">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td style="color:var(--muted); font-size:12px;">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn-show">
                                <i class="fas fa-eye me-1"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:40px; color:var(--muted);">
                            <i class="fas fa-shopping-bag fa-2x mb-2" style="color:#ddd; display:block;"></i>
                            No orders yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
