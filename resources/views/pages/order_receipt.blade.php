@extends('layouts.app')

@section('title', 'Order Receipt')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@push('meta')
    <x-open-graph
        title="Order #{{ $order->order_id }} - KeyBlitz"
        description="Order completed! You purchased {{ $order->listings->count() }} game(s) for €{{ number_format($order->total_price, 2) }}. Keys are ready in your account."
        image="{{ asset('images/og-image.png') }}"
        url="{{ route('orders.show', $order->order_id) }}"
        type="product"
    />
@endpush

@section('content')
@php
    $statusClass = $order->status === 'Completed' ? 'completed' : ($order->status === 'Pending' ? 'pending' : 'default');
@endphp

<div class="account-wrapper">
    <div class="account-hero">
        <div>
            <h1 class="account-title">Order #{{ $order->order_id }}</h1>
            <p class="account-meta">Here are the details of your purchase.</p>
        </div>
        <div class="account-pill">Total: {{ number_format($order->total_price, 2) }} €</div>
    </div>

    <div class="order-layout">
        <div class="account-card">
            <div class="account-card-footer" style="justify-content: space-between; align-items: center;">
                <div>
                    <div class="account-subtitle"><strong>Status:</strong> <span class="account-badge {{ $statusClass }}">{{ $order->status }}</span></div>
                    <div class="account-subtitle"><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="account-subtitle"><strong>Total:</strong> {{ number_format($order->total_price, 2) }} €</div>
            </div>

            @if($order->payment)
                <hr>
                <div class="account-subtitle"><strong>Payment method:</strong> {{ $order->payment->payment_method }}</div>
                <div class="account-subtitle"><strong>Payment status:</strong> {{ $order->payment->payment_status }}</div>
                <div class="account-subtitle"><strong>Paid at:</strong> {{ \Carbon\Carbon::parse($order->payment->date)->format('d/m/Y H:i') }}</div>
            @endif
        </div>

        <div class="account-card">
            <h3>Next steps</h3>
            <p>Your keys are available in <a href="{{ route('buyer.keys') }}">My Keys</a>.</p>
            <p>Need help? Visit <a href="{{ route('contact') }}">Contact</a>.</p>
            <a class="account-btn ghost" href="{{ route('orders.index') }}">Back to orders</a>
        </div>
    </div>

    <div class="account-card" style="margin-top: 1rem;">
        <h3>Items</h3>
        <table class="account-table">
            <thead>
                <tr>
                    <th>Game</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->listings as $listing)
                    <tr>
                        <td>{{ $listing->game->title ?? 'Item #' . $listing->listing_id }}</td>
                        <td>{{ number_format($listing->pivot->price_at_purchase, 2) }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
