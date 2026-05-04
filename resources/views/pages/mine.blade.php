@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/listings.css') }}">
@endpush

@section('content')
<div class="page-container">

    <div class="content-card">
    <h1 class="mb-3">My Listings</h1>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Game</th>
                <th>Available Keys</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($listings as $listing)
            <tr>
                <td>{{ $listing->game->title }}</td>
                <td>{{ $listing->game_items_count ?? 0 }}</td>
                <td>
                    @if(($listing->discount_percent ?? 0) > 0)
                        <span class="text-decoration-line-through text-muted">${{ number_format($listing->price, 2) }}</span>
                        <span class="fw-bold">${{ number_format($listing->effective_price, 2) }}</span>
                    @else
                        ${{ number_format($listing->price, 2) }}
                    @endif
                </td>
                <td>{{ $listing->discount_percent ?? 0 }}%</td>
                <td>{{ $listing->status }}</td>
                <td>
                    <div class="listing-actions">
                        <a href="{{ route('listing.edit', $listing->listing_id) }}" class="button button-primary">Edit</a>

                        <form action="{{ route('listing.destroy', $listing->listing_id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure?');">

                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button button-report">Delete</button>
                        </form>
                    </div>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
