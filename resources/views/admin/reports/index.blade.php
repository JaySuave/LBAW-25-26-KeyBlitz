@extends('layouts.app')

@section('title', 'Reports')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Reports <x-help-tip text="Review user reports for listings and reviews. Take action by updating status, adding notes, or closing problematic listings." /></h2>
                <p class="muted">Filter and manage user reports.</p>
            </div>
            <span class="admin-pill">Pending: {{ $pendingCount }}</span>
        </div>

        <div class="admin-filter-card">
            <form method="GET">
                <div class="admin-filter-row">
                    <div class="form-group">
                        <label>Status <x-help-tip text="Pending = Open + InReview. Use InReview when investigating. Mark Closed when resolved or Rejected if invalid." /></label>
                        <select name="status" class="form-contrast" style="width: 220px;">
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending (Open + InReview)</option>
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All statuses</option>
                            @foreach(['Open','InReview','Closed','Rejected'] as $opt)
                                <option value="{{ $opt }}" {{ $status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-filter-actions">
                        <button class="button button-primary" type="submit">Filter</button>
                    </div>
                </div>
            </form>
        </div>

@if($reports->isEmpty())
    <div class="admin-empty-state">
        <strong>No reports found yet.</strong>
        <p class="muted mb-0">Change the filter or revisit later once new reports arrive.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status</th>
                    <th>Reason</th>
                    <th>Buyer</th>
                    <th>Listing</th>
                    <th>Game</th>
                    <th>Context</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    @php
                        $listing = $report->listing;
                        $review = $report->review;
                        $reportGame = $listing?->game ?? $review?->game;
                        $fallbackGameId = $listing?->game_id ?? $review?->game_id;
                        $gameTitle = $reportGame?->title ?? ($fallbackGameId ? 'Game #'.$fallbackGameId : 'N/A');
                        $gameLinkId = $reportGame?->game_id ?? $fallbackGameId;
                        $gameUrl = $gameLinkId ? route('games.show', $gameLinkId) : null;
                    @endphp
                    <tr>
                        <td data-label="ID">#{{ $report->report_id }}</td>
                        <td data-label="Status"><span class="admin-status-pill {{ \Illuminate\Support\Str::slug($report->status, '-') }}">{{ \Illuminate\Support\Str::headline($report->status) }}</span></td>
                        <td data-label="Reason">{{ $report->reason }}</td>
                        <td data-label="Buyer">{{ $report->user->username ?? 'User #'.$report->user_id }}</td>
                        <td data-label="Listing/Review">
                            @if($listing)
                                Listing #{{ $listing->listing_id }}
                            @elseif($review)
                                Review #{{ $review->review_id }}
                            @else
                                -
                            @endif
                        </td>
                        <td data-label="Game">
                            @if($gameUrl)
                                <a href="{{ $gameUrl }}">{{ $gameTitle }}</a>
                            @else
                                {{ $gameTitle }}
                            @endif
                        </td>
                        <td data-label="Context" class="admin-context">
                            @if($listing)
                                <div><strong>Seller:</strong> {{ optional($listing->seller->user)->username ?? 'Seller #'.$listing->seller_id }}</div>
                                <div class="text-muted small">Price: {{ number_format($listing->price, 2) }} €</div>
                                <div class="text-muted small">Status: {{ $listing->status ?? 'N/A' }}</div>
                            @elseif($review)
                                <div class="text-muted small">Score: {{ $review->score }}/5</div>
                                <p class="mb-0 small">{{ \Illuminate\Support\Str::limit($review->text ?? 'No review text', 80) }}</p>
                            @else
                                -
                            @endif
                        </td>
                        <td data-label="Date">{{ $report->date ? \Carbon\Carbon::parse($report->date)->format('Y-m-d H:i') : '-' }}</td>
                        <td data-label="Actions" class="admin-actions">
                            <a class="button button-secondary" href="{{ route('admin.reports.show', $report) }}">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
@endif
</div>
@endsection
