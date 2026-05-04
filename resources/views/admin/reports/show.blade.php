@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('title', 'Report #'.$report->report_id)

@section('content')
<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Report #{{ $report->report_id }}</h2>
                <p class="muted">Filed {{ $report->date ? \Carbon\Carbon::parse($report->date)->diffForHumans() : 'N/A' }}</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="button button-secondary">Back to list</a>
        </div>

        <div class="mb-3">
            <span class="admin-badge">{{ \Illuminate\Support\Str::headline($report->status) }}</span>
        </div>

        <div class="admin-card mb-4">
            <div class="admin-card-body">
                <h5>Details</h5>
                <dl class="row mb-0">
            @php
                $listing = $report->listing;
                $review = $report->review;
                $reportGame = $listing?->game ?? $review?->game;
                $fallbackGameId = $listing?->game_id ?? $review?->game_id;
                $gameLinkId = $reportGame?->game_id ?? $fallbackGameId;
                $gameUrl = $gameLinkId ? route('games.show', $gameLinkId) : null;
            @endphp
            <dt class="col-sm-3">Buyer</dt>
            <dd class="col-sm-9">{{ $report->user->username ?? 'User #'.$report->user_id }}</dd>

            <dt class="col-sm-3">Reported item</dt>
            <dd class="col-sm-9">
                @if($listing)
                    Listing #{{ $listing->listing_id }}
                @elseif($review)
                    Review #{{ $review->review_id }}
                @else
                    Unknown target
                @endif
                @if($reportGame || $fallbackGameId)
                    — {{ $reportGame->title ?? 'Game #'.$fallbackGameId }}
                @endif
            </dd>

            @if($report->user_note)
                <dt class="col-sm-3">Reporter note</dt>
                <dd class="col-sm-9">{{ $report->user_note }}</dd>
            @endif

            <dt class="col-sm-3">Context</dt>
            <dd class="col-sm-9">
                @if($listing)
                    <div>
                        @if($gameUrl)
                            <a href="{{ $gameUrl }}" class="fw-semibold">View game listing</a>
                        @else
                            Game #{{ $listing->game_id ?? 'N/A' }}
                        @endif
                    </div>
                    <div class="text-muted small">Seller: {{ optional($listing->seller->user)->username ?? 'Seller #'.$listing->seller_id }}</div>
                    <div class="text-muted small">Price: {{ number_format($listing->price, 2) }} €</div>
                    <div class="text-muted small">Status: {{ $listing->status ?? 'N/A' }}</div>
                @elseif($review)
                    <div class="text-muted small">Score: {{ $review->score }}/5</div>
                    <p class="mb-0 small">{{ \Illuminate\Support\Str::limit($review->text ?? 'No review text', 200) }}</p>
                    <div class="text-muted small">Posted on {{ $review->date ? \Carbon\Carbon::parse($review->date)->format('Y-m-d') : 'Unknown date' }}</div>
                @else
                    <div>Unable to load listing or review details.</div>
                @endif
            </dd>

            <dt class="col-sm-3">Reason</dt>
            <dd class="col-sm-9">{{ $report->reason }}</dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $report->date ? \Carbon\Carbon::parse($report->date)->format('Y-m-d H:i') : 'N/A' }}</dd>

            @if($report->admin_note)
            <dt class="col-sm-3">Admin note</dt>
            <dd class="col-sm-9">{{ $report->admin_note }}</dd>
            @endif
        </dl>
            </div>
        </div>

        <div class="admin-create-card">
            <h3>Update status</h3>
            <form method="POST" action="{{ route('admin.reports.update', $report) }}">
                @csrf
                @method('PUT')
                
                <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>
                
                <div class="admin-filter-grid">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-contrast" required>
                            @foreach(['Open','InReview','Closed','Rejected'] as $opt)
                                <option value="{{ $opt }}" {{ $report->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_note">Admin note</label>
                        <textarea id="admin_note" name="admin_note" class="form-contrast" rows="3" placeholder="Optional context for the buyer/seller">{{ old('admin_note', $report->admin_note) }}</textarea>
                    </div>
                </div>

                <div class="admin-action-group">
                    <button class="button button-primary" type="submit">Save changes</button>
                    <a class="button button-secondary" href="{{ route('admin.reports.index') }}">Cancel</a>
                </div>
            </form>

            <div class="admin-action-group mt-3">
                <form method="POST" action="{{ route('admin.reports.update', $report) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="Rejected">
                    <input type="hidden" name="admin_note" value="{{ $report->admin_note }}">
                    <button class="button button-outline" type="submit">Dismiss report</button>
                </form>
                <form method="POST" action="{{ route('admin.reports.update', $report) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="Closed">
                    <input type="hidden" name="admin_note" value="{{ $report->admin_note }}">
                    <button class="button button-primary" type="submit">Mark resolved</button>
                </form>
            </div>

            @if($report->listing)
                <hr class="my-4" />
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Listing actions</h6>
                        <div class="text-muted">Current listing status: {{ $report->listing->status }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.closeListing', $report) }}">
                        @csrf
                        <button class="button button-report" type="submit" {{ $report->listing->status === 'Closed' ? 'disabled' : '' }}>
                            Close listing
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
