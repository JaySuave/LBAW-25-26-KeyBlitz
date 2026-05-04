@extends('layouts.app')

@section('title', 'Manage Orders')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
@php
    // Total number of orders for display in header
    $orderCount = method_exists($orders, 'total') ? $orders->total() : $orders->count();
@endphp

<div class="page-container">
    <div class="content-card admin-panel">
        {{-- Page header with analytics link and order count --}}
        <div class="admin-hero">
            <div>
                <h2>Manage Orders</h2>
                <p class="muted">Filter and track every order placed through the platform.</p>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <a href="{{ route('admin.orders.statistics') }}" class="button button-outline" style="margin-bottom: 0;">
                    <span class="btn-icon">📊</span>Analytics
                </a>
                <span class="admin-pill">{{ $orderCount }} {{ \Illuminate\Support\Str::plural('order', $orderCount) }}</span>
            </div>
        </div>

        {{-- Success / error alerts --}}
        @if(session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="admin-alert error">{{ session('error') }}</div>
        @endif

        {{-- Filter form --}}
        <div class="admin-filter-card">
            <form action="{{ route('admin.orders.search') }}" method="GET">
                <div class="admin-filter-grid">
                    {{-- User search --}}
                    <div class="form-group">
                        <label>User (Name/Email)</label>
                        <input type="text" name="user_search" class="form-contrast" placeholder="Search user..." value="{{ request('user_search') }}">
                    </div>
                    {{-- Order ID search --}}
                    <div class="form-group">
                        <label>Order ID</label>
                        <input type="text" name="order_id" class="form-contrast" placeholder="#123" value="{{ request('order_id') }}">
                    </div>
                    {{-- Order status filter --}}
                    <div class="form-group">
                        <label>Order Status</label>
                        <select name="status" class="form-contrast">
                            <option value="all">All</option>
                            <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Refused" {{ request('status') === 'Refused' ? 'selected' : '' }}>Refused</option>
                        </select>
                    </div>
                    {{-- Payment status filter --}}
                    <div class="form-group">
                        <label>Payment Status</label>
                        <select name="payment_status" class="form-contrast">
                            <option value="all">All</option>
                            <option value="Completed" {{ request('payment_status') === 'Completed' ? 'selected' : '' }}>Paid</option>
                            <option value="Pending" {{ request('payment_status') === 'Pending' ? 'selected' : '' }}>Unpaid</option>
                            <option value="Failed" {{ request('payment_status') === 'Failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                </div>
                {{-- Filter action buttons --}}
                <div class="admin-filter-actions">
                    <button type="submit" class="button button-primary">Filter</button>
                    <a href="{{ route('admin.orders.index') }}" class="button button-secondary">Reset</a>
                </div>
            </form>
        </div>

        {{-- Orders table --}}
        @if($orders->isEmpty())
            <div class="admin-empty-state">No orders found.</div>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>#{{ $order->order_id }}</td>
                                <td>
                                    <div>{{ $order->user->username ?? 'N/A' }}</div>
                                    <small class="muted">{{ $order->user->email ?? '' }}</small>
                                </td>
                                <td>€{{ number_format($order->total_price, 2) }}</td>
                                {{-- Status with pill styling --}}
                                <td>
                                    <span class="admin-status-pill {{ \Illuminate\Support\Str::slug($order->status, '-') }}">
                                        {{ \Illuminate\Support\Str::headline($order->status) }}
                                    </span>
                                </td>
                                {{-- Payment status --}}
                                <td>
                                    @php $pStatus = optional($order->payment)->payment_status; @endphp
                                    @if($pStatus)
                                        <span class="admin-status-pill {{ \Illuminate\Support\Str::slug($pStatus, '-') }}">
                                            {{ \Illuminate\Support\Str::headline($pStatus) }}
                                        </span>
                                    @else
                                        <span class="muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d') }}</td>
                                {{-- Action buttons for each order --}}
                                <td>
                                    <div class="admin-action-group">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="button button-secondary">View</a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button-report" onclick="return confirm('Delete order #{{ $order->order_id }}?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination links --}}
            {{ $orders->links() }}
        @endif
    </div>
</div>
@endsection
