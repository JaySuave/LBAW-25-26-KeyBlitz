@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/listings.css') }}">
<link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@push('meta')
    <x-open-graph
        title="Sales History - KeyBlitz Seller Dashboard"
        description="Track your game key sales and earnings on KeyBlitz. Manage your listings and grow your seller reputation."
        image="{{ asset('images/og-image.png') }}"
        url="{{ route('seller.sales') }}"
        type="website"
    />
@endpush
@section('content')
@php
    $salesCount = method_exists($sales, 'total') ? $sales->total() : $sales->count();
@endphp

<div class="account-wrapper">
    <div class="account-hero">
        <div>
            <h1 class="account-title">Sales History</h1>
            <p class="account-meta">Review completed sales and track which games you have sold.</p>
        </div>
        <div class="account-pill">{{ $salesCount }} {{ \Illuminate\Support\Str::plural('sale', $salesCount) }}</div>
    </div>

    <div class="row">
        <div class="column">
            @if($sales->isEmpty())
                <div class="account-empty">
                    You haven't made any sales yet. <a href="{{ route('listings.create') }}">Create a listing</a> to start selling.
                </div>
            @else
                <div class="table-responsive">
                    <table class="account-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Game</th>
                                <th>Listing</th>
                                <th>Buyer</th>
                                <th>Price</th>
                                <th>Sold At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                                <tr>
                                    <td>#{{ $sale->order_id }}</td>
                                    <td>{{ $sale->game_title }}</td>
                                    <td>#{{ $sale->listing_id }}</td>
                                    <td>{{ $sale->buyer_username ?? 'Buyer' }}</td>
                                    <td>{{ number_format($sale->price_at_purchase, 2) }} €</td>
                                    <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="account-pagination">
                    {{ $sales->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
