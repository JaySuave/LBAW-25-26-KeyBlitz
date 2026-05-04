@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('title', 'Your Cart')

@section('content')
<div class="cart-page">
<h2 class="mb-4 fw-bold">Your Cart</h2>

@if ($errors->has('cart'))
    <div class="alert alert-danger">{{ $errors->first('cart') }}</div>
@endif
@if ($errors->has('checkout'))
    <div class="alert alert-danger">{{ $errors->first('checkout') }}</div>
@endif

@if(!$cart || $cart->listings->isEmpty())
    <div class="alert alert-info cart-empty">
        Your cart is empty.
    </div>
@else
    <table class="table cart-table align-middle">
        <thead>
            <tr>
                <th>Game</th>
                <th>Platform</th>
                <th>Region</th>
                <th>Listing ID</th>
                <th>Price</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @php $total = 0; @endphp
        @foreach($cart->listings as $listing)
            @php $total += $listing->effective_price; @endphp
            <tr>
                <td class="cart-title">{{ $listing->game->title }}</td>
                <td class="cart-meta">{{ $listing->game->platform }}</td>
                <td class="cart-meta">{{ $listing->gameItems()->value('region') ?? 'N/A' }}</td>
                <td class="cart-meta">#{{ $listing->listing_id }}</td>
                    <td class="text-center cart-price">
                        @if(($listing->discount_percent ?? 0) > 0)
                            <div class="text-decoration-line-through text-muted">{{ number_format($listing->price, 2) }} €</div>
                            <div class="fw-bold">{{ number_format($listing->effective_price, 2) }} €</div>
                            <div class="text-success small">-{{ $listing->discount_percent }}%</div>
                        @else
                            {{ number_format($listing->price, 2) }} €
                        @endif
                    </td>
                    <td class="text-center">
                        <form method="POST" action="{{ route('cart.remove', $listing->listing_id) }}">
                        @csrf
                        @method('DELETE')
                            <button type="submit" class="button button-report">
                                Remove
                            </button>
                        </form>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                    <th colspan="5" class="text-end">Total</th>
                    <th class="text-center">{{ number_format($total, 2) }} €</th>
            </tr>
        </tfoot>
    </table>

    <div class="mt-4 cart-actions">
        <a href="{{ route('games.index') }}" class="button button-secondary">
            Continue shopping
        </a>
        <a href="{{ route('checkout.show') }}" class="button button-primary">
            Proceed to checkout
        </a>
    </div>
@endif
</div>
@endsection
