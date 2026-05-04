@extends('layouts.app')

@section('title', 'Edit Order #' . $order->order_id)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Edit Order #{{ $order->order_id }}</h2>
                <p class="muted">Manage status, payment, and visibility for this purchase.</p>
            </div>
            <span class="admin-pill">€{{ number_format($order->total_price, 2) }}</span>
        </div>

        {{-- Success or error messages --}}
        @if(session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="admin-alert error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Order status and total price --}}
            <div class="admin-filter-grid">
                <div class="form-group">
                    <label for="status">Order Status *</label>
                    <select name="status" id="status" class="form-contrast" required>
                        <option value="Pending" {{ old('status', $order->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Completed" {{ old('status', $order->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Refused" {{ old('status', $order->status) == 'Refused' ? 'selected' : '' }}>Refused</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Total Price</label>
                    <input type="text" class="form-contrast" value="€{{ number_format($order->total_price, 2) }}" readonly>
                    <input type="hidden" name="total_price" value="{{ $order->total_price }}">
                </div>
            </div>

            {{-- Customer info and order date --}}
            <div class="form-group">
                <label>Customer</label>
                <input type="text" class="form-contrast" value="{{ $order->user->username ?? 'N/A' }} ({{ $order->user->email ?? '' }})" readonly>
            </div>

            <div class="form-group">
                <label>Order Date</label>
                <input type="text" class="form-contrast" value="{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d H:i:s') }}" readonly>
            </div>

            {{-- Listings table --}}
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Game</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->listings as $listing)
                            <tr>
                                <td>{{ $listing->game->title ?? 'Unknown Game' }}</td>
                                <td>€{{ number_format($listing->pivot->price_at_purchase, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="muted">No items in this order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Fetch payment info from DB --}}
            @php
                $payment = DB::table('payment')->where('order_id', $order->order_id)->first();
            @endphp

            @if($payment)
                {{-- Payment details --}}
                <div class="admin-filter-card">
                    <h3>Payment Information</h3>
                    <div class="admin-filter-grid">
                        <div class="form-group">
                            <label for="payment_status">Payment Status</label>
                            <select name="payment_status" id="payment_status" class="form-contrast">
                                <option value="Pending" {{ old('payment_status', $payment->payment_status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Completed" {{ old('payment_status', $payment->payment_status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Failed" {{ old('payment_status', $payment->payment_status) == 'Failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="payment_method">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-contrast">
                                <option value="Credit Card" {{ old('payment_method', $payment->payment_method) == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="MBWay" {{ old('payment_method', $payment->payment_method) == 'MBWay' ? 'selected' : '' }}>MBWay</option>
                                <option value="PayPal" {{ old('payment_method', $payment->payment_method) == 'PayPal' ? 'selected' : '' }}>PayPal</option>
                            </select>
                        </div>
                    </div>
                </div>
            @else
                <div class="admin-alert error">No payment information found for this order.</div>
            @endif

            {{-- Action buttons --}}
            <div class="admin-action-group">
                <button type="submit" class="button button-primary">Update Order</button>
                <a href="{{ route('admin.orders.index') }}" class="button button-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
