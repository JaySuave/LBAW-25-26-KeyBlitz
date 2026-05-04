@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="page-container checkout-page">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    <h2 class="mb-4 fw-bold">Checkout <x-help-tip text="After payment, game keys will be instantly delivered to 'My Keys'. You'll receive a notification when the order is complete." /></h2>

@if(!$cart || $cart->listings->isEmpty())
    <div class="alert alert-info">
        Your cart is empty.
    </div>
    <a href="{{ route('games.index') }}" class="btn btn-outline-secondary mt-3">
        Back to games
    </a>
@else
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <h4>Order summary</h4>
    <ul class="list-group mb-3">
        @php $total = 0; @endphp
        @foreach($cart->listings as $listing)
            @php $total += $listing->effective_price; @endphp
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $listing->game->title }}</strong>
                    <div class="small text-muted">
                        Platform: {{ $listing->game->platform }} |
                        Region: {{ $listing->gameItems()->value('region') ?? 'N/A' }} |
                        Listing #{{ $listing->listing_id }}
                    </div>
                </div>
                <span>
                    @if(($listing->discount_percent ?? 0) > 0)
                        <span class="text-decoration-line-through text-muted">{{ number_format($listing->price, 2) }} €</span>
                        <span class="fw-bold">{{ number_format($listing->effective_price, 2) }} €</span>
                        <span class="text-success">-{{ $listing->discount_percent }}%</span>
                    @else
                        {{ number_format($listing->price, 2) }} €
                    @endif
                </span>
            </li>
        @endforeach
        <li class="list-group-item d-flex justify-content-between">
            <strong>Total</strong>
            <strong>{{ number_format($total, 2) }} €</strong>
        </li>
    </ul>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <h4 class="mb-3">Payment method <x-help-tip text="All payment methods are secure. Transactions are processed instantly and game keys are delivered automatically." /></h4>

        <div class="mb-3 form-check">
            <input class="form-check-input" type="radio" name="payment_method"
                   value="Credit Card" id="pm-card" checked>
            <label class="form-check-label" for="pm-card">
                Credit Card <x-help-tip position="right" text="Visa, Mastercard, and American Express accepted. Instant processing." />
            </label>
        </div>
        <div class="mb-3 form-check">
            <input class="form-check-input" type="radio" name="payment_method"
                   value="MBWay" id="pm-mbway">
            <label class="form-check-label" for="pm-mbway">
                MBWay <x-help-tip position="right" text="Portuguese mobile payment method. Fast and secure for local users." />
            </label>
        </div>
        <div class="mb-3 form-check">
            <input class="form-check-input" type="radio" name="payment_method"
                   value="PayPal" id="pm-paypal">
            <label class="form-check-label" for="pm-paypal">
                PayPal <x-help-tip position="right" text="Use your PayPal balance or linked payment methods. Buyer protection included." />
            </label>
        </div>

        <button type="submit" class="button button-primary">
            Confirm purchase
        </button>
        <a href="{{ route('cart.index') }}" class="button button-secondary">
            Back to cart
        </a>
    </form>
    </div>
@endif
@endsection
