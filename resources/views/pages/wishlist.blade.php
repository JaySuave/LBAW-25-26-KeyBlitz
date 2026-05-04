@extends('layouts.app')

@section('title', 'My Wishlist')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')
@php
    $wishlistCount = method_exists($games, 'total') ? $games->total() : $games->count();
@endphp

<div class="account-wrapper">
    <div class="account-hero">
        <div>
            <h1 class="account-title">My Wishlist</h1>
            <p class="account-meta">Keep track of games you want to play next.</p>
        </div>
        <div class="account-pill">{{ $wishlistCount }} {{ \Illuminate\Support\Str::plural('game', $wishlistCount) }}</div>
    </div>

    @if($games->isEmpty())
        <div class="account-empty">
            Your wishlist is empty. <a href="{{ route('games.index') }}">Browse games</a> to add favorites.
        </div>
    @else
        <div class="account-grid">
            @foreach($games as $game)
                <div class="account-card">
                    <h3>{{ $game->title }}</h3>
                    <p class="account-subtitle">{{ $game->platform }}</p>
                    <div>
                        @forelse($game->categories as $category)
                            <span class="account-chip">{{ $category->name }}</span>
                        @empty
                            <span class="account-subtitle">No categories</span>
                        @endforelse
                    </div>
                    <div class="account-card-footer">
                        <a href="{{ route('games.show', $game->game_id) }}" class="button button-primary">View</a>
                        <form method="POST" action="{{ route('wishlist.remove', $game->game_id) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="button button-report">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="account-pagination">
            {{ $games->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
