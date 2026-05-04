@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
@endpush

@section('title', ($seller->seller_name ?? $seller->user->username) . ' - Seller Profile')

@push('meta')
    <x-open-graph
        title="{{ $seller->seller_name ?? $seller->user->username }} - Seller Profile"
        description="Browse {{ $seller->seller_name ?? $seller->user->username }}'s game listings on KeyBlitz. {{ $seller->no_sales ?? 0 }} games sold. Reputation: {{ $seller->rep_badge ?? 'New' }}"
        image="{{ $seller->user->avatar_url ?? asset('images/default_avatar.png') }}"
        url="{{ route('seller.profile', $seller->seller_id) }}"
        type="profile"
    />
@endpush

@section('content')
    <div class="seller-profile-page">
        <div class="seller-layout">
            <section class="content-card seller-card">
                <div class="seller-avatar">
                    @if($seller->user->avatar_url ?? false)
                        <img src="{{ $seller->user->avatar_url }}" alt="{{ $seller->seller_name ?? $seller->user->username }}" />
                    @else
                        <span>
                            {{ strtoupper(substr($seller->seller_name ?? $seller->user->username, 0, 2)) }}
                        </span>
                    @endif
                </div>
                <div>
                    <h4 class="seller-name">
                        {{ $seller->seller_name ?? $seller->user->username }}
                        @php
                            $badgeText = $badge ?? ($seller->rep_badge ?? 'New');
                            $badgeClass = 'seller-badge badge-' . \Illuminate\Support\Str::slug($badgeText);
                        @endphp
                        <span class="{{ $badgeClass }}">{{ $badgeText }}</span>
                    </h4>
                    @if($seller->seller_rating)
                        <div class="seller-rating">
                            <span class="visually-hidden">Rating: {{ number_format($seller->seller_rating, 1) }} out of 5 stars</span>
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($seller->seller_rating))
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                @elseif($i == ceil($seller->seller_rating) && fmod($seller->seller_rating, 1) >= 0.5)
                                    <i class="fas fa-star-half-alt" aria-hidden="true"></i>
                                @else
                                    <i class="far fa-star" aria-hidden="true"></i>
                                @endif
                            @endfor
                            <span aria-hidden="true">{{ number_format($seller->seller_rating, 1) }}/5.0</span>
                        </div>
                    @endif
                </div>
                <div class="seller-stats">
                    <div class="seller-stat">
                        <span class="stat-value">{{ $activeListingsCount ?? 0 }}</span>
                        <span class="stat-label">Active Listings</span>
                    </div>
                    <div class="seller-stat">
                        <span class="stat-value">{{ $totalSales ?? 0 }}</span>
                        <span class="stat-label">Total Sales</span>
                    </div>
                </div>
                @auth
                    <div class="seller-actions">
                        <a href="mailto:{{ $seller->user->email }}" class="button button-outline button-small">
                            <i class="fas fa-envelope" aria-hidden="true"></i> Contact Seller
                        </a>
                    </div>
                @endauth
            </section>

            <section class="content-card listings-card">
                <div class="listings-header">
                    <h4>Available Games</h4>
                    <span class="listings-count">{{ $listings->count() ?? 0 }} active listings</span>
                </div>
                @if($listings && $listings->count() > 0)
                    <div class="listings-grid">
                        @foreach($listings as $listing)
                            <article class="listing-card">
                                <div>
                                    <h5 class="listing-title">{{ $listing->game->title ?? 'Game #' . $listing->game_id }}</h5>
                                    <p class="listing-platform">Platform: {{ $listing->game->platform ?? 'Unknown' }}</p>
                                </div>
                                <div class="listing-footer">
                                    <span class="listing-price">{{ number_format($listing->price, 2) }} €</span>
                                    <a href="{{ route('games.show', $listing->game_id) }}" class="button button-primary button-small">
                                        View Game
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="empty-text">This seller currently has no active listings.</p>
                @endif
            </section>
        </div>
    </div>
@endsection