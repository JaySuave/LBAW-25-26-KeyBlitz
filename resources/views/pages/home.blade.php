@extends('layouts.app')

@section('title', 'KeyBlitz - Game Key Marketplace')

@push('styles')
    {{-- Add any home-page-specific CSS here --}}
@endpush

@push('meta')
    <x-open-graph
        title="KeyBlitz - Game Key Marketplace"
        description="Buy and sell game keys safely. Instant delivery, secure payments, trusted sellers. Find the best deals on your favorite games."
        image="{{ asset('images/og-image.png') }}"
        url="{{ route('home') }}"
        type="website"
    />
@endpush

@section('content')

    <div class="hero-section">
        <div class="hero-content">
            <h1>Welcome to KeyBlitz!</h1>
            <p class="hero-subtitle">Your secure and fast digital key marketplace</p>
            <div class="hero-actions">
                <a href="{{ route('games.index') }}" class="button button-primary">Browse Games</a>
                @guest
                    <a href="{{ route('register') }}" class="button button-outline">Get Started</a>
                @endguest
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main-content">

            {{-- Featured games section --}}
            <div class="games-section">
                <div class="section-header">
                    <h2>See our Deals</h2>
                    <a href="{{ route('games.index') }}" class="view-all">View All
                        <i class="fa-solid fa-arrow-right icon-arrow" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="game-grid">
                    @forelse($games as $game)
                        <a href="{{ url('/games/' . $game->game_id) }}" class="button-view">
                            <div class="game-card">
                                <div class="game-card-header">
                                    <h3>{{ $game->title }}</h3>
                                    <span class="platform-badge">{{ $game->platform }}</span>
                                    @if($game->rating)
                                        <div class="game-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= floor($game->rating))
                                                    <span class="star full">★</span>
                                                @elseif ($i - $game->rating < 1)
                                                    <span class="star half">★</span>
                                                @else
                                                    <span class="star empty">☆</span>
                                                @endif
                                            @endfor
                                            <span class="rating-number">{{ number_format($game->rating, 1) }}</span>
                                        </div>
                                    @else
                                        <div class="no-reviews">No reviews yet</div>
                                    @endif
                                </div>

                                <div class="game-card-image">
                                    @if($game->image)
                                        <img src="{{ $game->image->url }}" alt="{{ $game->title }} cover" loading="lazy">
                                    @else
                                        <img src="{{ asset('images/default_cover.png') }}" alt="Default game cover" loading="lazy">
                                    @endif
                                </div>

                                <div class="game-card-footer">
                                    View Details
                                    <i class="fa-solid fa-arrow-right icon-arrow" aria-hidden="true"></i>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <p>No games available at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="sidebar">
                @auth
                    {{-- User card --}}
                    <div class="sidebar-card user-card">
                        <div class="user-header">
                            @if(Auth::user()->avatar_url)
                                <div class="user-avatar"><img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}"></div>
                            @else
                                <div class="user-avatar">{{ substr(Auth::user()->username, 0, 1) }}</div>
                            @endif
                            <div>
                                <h3>{{ Auth::user()->username }}</h3>
                                <p class="user-status">Active Member</p>
                            </div>
                        </div>

                        <nav class="sidebar-nav">
                            <a href="{{ route('profile.show') }}" class="nav-item">
                                <span>👤</span> My Profile
                            </a>
                            <a href="{{ route('orders.index') }}" class="nav-item">
                                <span>📦</span> Purchase History
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="nav-item">
                                <span>❤️</span> Wishlist
                            </a>
                        </nav>
                    </div>

                    {{-- Seller card --}}
                    @if(Auth::user()->isSeller())
                        <div class="sidebar-card seller-card">
                            <h3>💼 Seller Panel</h3>
                            <div class="button-group">
                                <a href="{{ route('listings.create') }}" class="button button-primary button-small">
                                    + Add Listing
                                </a>
                                <a href="{{ route('listing.mine') }}" class="button button-outline button-small">
                                    Manage Listings
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Admin card --}}
                    @if(Auth::user()->isAdmin())
                        <div class="sidebar-card admin-card">
                            <h3>⚙️ Admin Panel</h3>
                            <div class="button-group">
                                <a href="{{ route('admin.users.index') }}" class="button button-admin button-small">
                                    Manage Users
                                </a>
                                <a href="{{ route('admin.categories.index') }}" class="button button-admin button-small">
                                    Manage Categories
                                </a>
                                <a href="{{ route('admin.orders.index') }}" class="button button-admin button-small">
                                    Manage Orders
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    {{-- Guest cards --}}
                    <div class="sidebar-card guest-card">
                        <h3>Join KeyBlitz!</h3>
                        <p>Create an account to buy games and leave reviews.</p>
                        <div class="button-group">
                            <a href="{{ route('login') }}" class="button button-primary button-small">Login</a>
                            <a href="{{ route('register') }}" class="button button-outline button-small">
                                Register
                            </a>
                        </div>
                    </div>

                    <div class="sidebar-card features-card">
                        <h3>Why Choose Us?</h3>
                        <ul class="features-list">
                            <li>Instant key delivery</li>
                            <li>Secure transactions</li>
                            <li>Verified sellers</li>
                            <li>24/7 support</li>
                        </ul>
                    </div>
                @endauth
            </aside>
        </div> 
    </div>
@endsection
