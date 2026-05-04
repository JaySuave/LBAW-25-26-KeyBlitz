@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
@endpush

@section('title', $game->title)

@push('meta')
    <x-open-graph
        title="{{ $game->title }}"
        description="{{ $game->description ?? 'Discover ' . $game->title . ' on KeyBlitz - the ultimate game key marketplace.' }}"
        image="{{ $game->image ? $game->image->url : asset('images/default_cover.png') }}"
        url="{{ route('games.show', $game->game_id) }}"
        type="product"
    />
@endpush

@section('content')
<div class="game-detail-page container">
    <div class="game-header row mb-4">
        <div class="col-md-3 d-flex align-items-center justify-content-center">
            <div class="game-image-sidebar">
                {{-- Display game cover or default cover --}}
                @if($game->image)
                    <img src="{{ $game->image->url }}" alt="{{ $game->title }}" class="img-fluid">
                @else
                    <img src="{{ asset('images/default_cover.png') }}" alt="Default Cover" class="img-fluid">
                @endif
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="game-title">{{ $game->title }}</h2>

            {{-- Categories and platform badges --}}
            <div class="game-cats-platform d-flex flex-wrap align-items-center">
                @if($game->categories->count() > 0)
                    <div class="game-categories">
                        <strong>Categories:</strong>
                        @foreach($game->categories as $category)
                            <span class="category-badge">{{ $category->name }}</span>
                        @endforeach
                    </div>
                @endif

                @if(!empty($game->platform))
                    <div class="game-platform ms-3">
                        <strong>Platform:</strong>
                        <span class="platform-badge">{{ $game->platform }}</span>
                    </div>
                @endif
            </div>

            {{-- Average rating display --}}
            <div class="game-meta mb-3">
                @if(isset($reviews) && $reviews->count() > 0)
                    @php $averageScore = $reviews->avg('score'); @endphp
                    <div class="meta-item average">
                        <span class="meta-label">Average Rating:</span>
                        <div class="average-rating-stars d-inline-block">
                            <span class="visually-hidden">Average rating: {{ number_format($averageScore, 1) }} out of 5 stars</span>
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($averageScore))
                                    <i class="fas fa-star avg-star" aria-hidden="true"></i>
                                @elseif($i - 0.5 <= $averageScore && $averageScore < $i)
                                    <i class="fas fa-star-half-alt avg-star" aria-hidden="true"></i>
                                @else
                                    <i class="far fa-star avg-star" aria-hidden="true"></i>
                                @endif
                            @endfor
                            <span class="average-score" aria-hidden="true">{{ number_format($averageScore, 1) }}/5</span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Game description --}}
            @if($game->description)
                <p class="game-description">{{ $game->description }}</p>
            @endif

            {{-- Wishlist and review actions for logged-in users --}}
            @auth
                <div class="wishlist-section mt-3">
                    @php
                        $inWishlist = auth()->user()
                            ->wishlist()
                            ->wherePivot('game_id', $game->game_id)
                            ->exists();
                    @endphp
                    @if($inWishlist)
                        <form method="POST" action="{{ route('wishlist.remove', $game->game_id) }}" class="wishlist-form d-inline-block">
                            @csrf
                            <button class="button remove-wishlist button-small">Remove from wishlist</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('wishlist.store') }}" class="wishlist-form d-inline-block">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <button class="button button-primary button-small">Add to wishlist</button>
                        </form>
                    @endif
                </div>
                @if(!empty($canReview) && $canReview)
                    <div class="mt-3">
                        <a href="{{ route('reviews.create', $game->game_id) }}" class="button button-primary">Add Review</a>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <hr class="section-divider">

    {{-- Available listings --}}
    <h4 class="section-title">Available Listings</h4>
    @if(isset($listings) && $listings->count() > 0)
        <div class="listings-table">
            <div class="table-header">
                <div>Listing ID</div>
                <div>Region</div>
                <div>Seller</div>
                <div>Price</div>
                <div></div>
            </div>
            @foreach($listings as $listing)
                <div class="table-row">
                    <div class="table-cell">#{{ $listing->listing_id }}</div>
                    <div class="table-cell">{{ $listing->gameItems()->value('region') ?? 'N/A' }}</div>
                    <div class="table-cell">
                        @if($listing->seller)
                            <a href="{{ route('seller.profile', $listing->seller->seller_id) }}" class="seller-link">
                                {{ $listing->seller->seller_name ?? $listing->seller->user->username ?? 'Seller #' . $listing->seller_id }}
                            </a>
                            @if(isset($listing->seller->seller_rating) && $listing->seller->seller_rating >= 4.0)
                                <span class="seller-rating">{{ number_format($listing->seller->seller_rating, 1) }} ★</span>
                            @endif
                        @else
                            <span class="meta-value">Unknown seller</span>
                        @endif
                    </div>
                    <div class="table-cell price-cell">
                        @if(($listing->discount_percent ?? 0) > 0)
                            <span class="text-decoration-line-through text-muted">{{ number_format($listing->price, 2) }} €</span>
                            <span class="fw-bold">{{ number_format($listing->effective_price, 2) }} €</span>
                            <span class="text-success">-{{ $listing->discount_percent }}%</span>
                        @else
                            {{ number_format($listing->price, 2) }} €
                        @endif
                    </div>
                    <div class="table-cell table-actions d-flex flex-column">
                        @auth
                            <form action="{{ route('cart.add', $listing->listing_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="add-cart-btn button button-primary button-small">Add to cart</button>
                            </form>
                            {{-- Reporting for listings not owned by user --}}
                            @if(optional($listing->seller)->user_id !== Auth::id())
                                <a href="{{ route('report.create', ['type' => 'listing', 'id' => $listing->listing_id]) }}" class="button button-report button-outline button-small">
                                    Report Listing
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="login-btn button button-secondary button-small">
                                Login to buy
                            </a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-listings">
            <p class="no-listings-text">No active listings for this game.</p>
        </div>
    @endif

    {{-- User reviews --}}
    <br>
    <h4 class="section-title">User Reviews</h4>
    @if(isset($reviews) && $reviews->count() > 0)
        <div class="review-container">
            @foreach($reviews as $review)
                <div class="review-card">
                    <div class="review-header">
                        <span class="reviewer-name">{{ $review->user->username ?? 'Anonymous' }}</span>
                        <div class="review-header-actions">
                            @auth
                                {{-- Report button for reviews not owned by user --}}
                                @if(Auth::id() !== $review->user_id)
                                    <a href="{{ route('report.create', ['type' => 'review', 'id' => $review->review_id]) }}" class="button button-report button-outline button-small report-review-btn">
                                        Report Review
                                    </a>
                                @endif
                            @endauth    
                            {{-- Admin moderation button --}}
                            @if(Auth::check() && Auth::user()->isAdmin())
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review->review_id) }}" onsubmit="return confirm('Admin: Remove this review?');" class="review-actions" style="display:inline; margin-left: 5px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button-report button-outline button-small delete-review-btn">
                                        <i class="fas fa-trash-alt me-1" aria-hidden="true"></i> Admin Del
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="review-rating">
                        <span class="visually-hidden">Rating: {{ $review->score }} out of 5 stars</span>
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->score)
                                <i class="fas fa-star star-rating" aria-hidden="true"></i>
                            @else
                                <i class="far fa-star star-rating" aria-hidden="true"></i>
                            @endif
                        @endfor
                        <span class="rating-score" aria-hidden="true">{{ $review->score }}/5</span>
                    </div>
                    <p class="review-text">{{ $review->text ?? 'No review text provided.' }}</p>
                    <div class="review-bottom">
                        <small class="review-date">{{ $review->date ? \Carbon\Carbon::parse($review->date)->format('M d, Y') : 'Unknown date' }}</small>

                        @auth
                            @if(Auth::id() === $review->user_id)
                                <div class="review-actions-bottom">
                                    <a href="{{ route('reviews.edit', $review->review_id) }}" class="button button-small button-outline review-compact-btn">
                                        <i class="fas fa-edit" aria-hidden="true"></i> Edit
                                    </a>

                                    <form method="POST" action="{{ route('reviews.destroy', $review->review_id) }}" onsubmit="return confirm('Are you sure you want to delete your review?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-report review-compact-btn">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-reviews">
            <p class="no-reviews-text">No reviews yet for this game.</p>
        </div>
    @endif
</div>
@endsection