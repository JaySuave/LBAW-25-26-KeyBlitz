@extends('layouts.app')

@section('title', 'Purchase History')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
@php
    $orderCount = method_exists($orders, 'total') ? $orders->total() : $orders->count();
@endphp

<div class="account-wrapper">
    <div class="account-hero">
        <div>
            <h1 class="account-title">Purchase History</h1>
            <p class="account-meta">Review your previous orders and their status.</p>
        </div>
        <div class="account-pill">{{ $orderCount }} {{ \Illuminate\Support\Str::plural('order', $orderCount) }}</div>
    </div>

    @if ($orders->isEmpty())
        <div class="account-empty">
            You haven't placed any orders yet. <a href="{{ route('games.index') }}">Browse games</a> to get started.
        </div>
    @else
        <div class="table-responsive">
            <table class="account-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php
                            $statusClass = $order->status === 'Completed' ? 'completed' : ($order->status === 'Pending' ? 'pending' : 'default');
                        @endphp
                        <tr>
                            <td>#{{ $order->order_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="account-badge {{ $statusClass }}">{{ $order->status }}</span>
                            </td>
                            <td>
                                <ul class="account-list">
                                    @foreach ($order->listings as $listing)
                                        <li>
                                            {{ $listing->game->title ?? 'Item #' . $listing->listing_id }}
                                            <span class="muted">({{ number_format($listing->pivot->price_at_purchase, 2) }} €)</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td><strong>{{ number_format($order->total_price, 2) }} €</strong></td>
                            <td>
                                <a href="{{ route('orders.show', $order->order_id) }}" class="button button-secondary mb-0">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="account-pagination">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
