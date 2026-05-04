@extends('layouts.app')

@section('title', 'Browse Games')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/games.css') }}">
@endpush

@push('meta')
    <x-open-graph
        title="Browse Games - KeyBlitz"
        description="Discover thousands of game keys across all platforms. Find the best deals and instant delivery on KeyBlitz."
        image="{{ asset('images/og-image.png') }}"
        url="{{ route('games.index') }}"
        type="website"
    />
@endpush

@section('content')
<div class="page-container games-wrapper">
    <div class="games-hero">
        <div>
            <h1 class="games-title">Browse Games</h1>
            <div class="games-meta">Search, filter, and discover titles across all platforms.</div>
        </div>
        <div class="games-pill">Live search enabled</div>
    </div>

    <div class="games-layout">
        <aside class="games-panel">
            <h2><span>Filters</span></h2>
            <form action="{{ route('games.index') }}" method="GET" id="game-filter-form">
                <div class="mb-3">
                    <div class="games-label">Name</div>
                    <input type="text" name="search" class="games-input" value="{{ request('search') }}" placeholder="Ex: Elden Ring">
                </div>

                <div class="mb-3">
                    <div class="games-label">Category</div>
                    <select name="category" class="games-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ request('category') == $cat->category_id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <div class="games-label">Platform</div>
                    <select name="platform" class="games-select">
                        <option value="">All Platforms</option>
                        @foreach($platforms as $plat)
                            <option value="{{ $plat }}" {{ request('platform') == $plat ? 'selected' : '' }}>
                                {{ $plat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="games-filter-actions">
                    <button type="submit" class="button button-primary">Apply</button>
                    <button type="button" class="button button-secondary button-outline" id="game-filter-clear">Reset</button>
                </div>
            </form>
        </aside>

        <section class="games-main">
            <div class="games-main-header">
                <div>
                    <div class="games-section-label">Catalog</div>
                    <div class="games-section-title">Available Games</div>
                </div>
                <div class="games-pill" id="game-results-count">{{ $games->total() }} games found</div>
            </div>

            <div class="games-grid" id="game-results">
                @include('pages.partials.game-grid', ['games' => $games])
            </div>

            <div class="games-pagination" id="game-pagination">
                {{ $games->links('pagination::bootstrap-5') }}
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/games.js') }}" defer></script>
@endpush