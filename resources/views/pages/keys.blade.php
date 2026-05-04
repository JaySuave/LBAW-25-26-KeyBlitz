@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/keys.css') }}">
@endpush

@section('title', 'My Keys')

@section('content')
    <div class="page-container keys-page">
        <div class="content-card keys-card">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="mb-1 fw-bold">My Game Keys</h2>
                    <p class="text-muted mb-0">Track your purchases, leave reviews, and flag any issues for the team.</p>
                </div>
            </div>

            {{-- No keys message --}}
            @if($keys->isEmpty())
                <div class="account-empty text-center">
                    You don't own any keys yet. <a href="{{ route('games.index') }}">Browse games</a> to buy keys.
                </div>
            @else
                {{-- Table of owned keys --}}
                <div class="table-responsive keys-table-wrapper">
                    <table class="table align-middle mb-0 keys-table">
                        <thead>
                            <tr>
                                <th>Game</th>
                                <th>Platform</th>
                                <th>Region</th>
                                <th>Key</th>
                                <th>Review</th>
                                <th>Report Issue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keys as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('games.show', $item->game->game_id) }}" class="keys-link">
                                            {{ $item->game->title }}
                                        </a>
                                    </td>

                                    <td>{{ $item->game->platform }}</td>
                                    <td>{{ $item->region }}</td>
                                    <td><code class="keys-code">{{ $item->key_value }}</code></td>

                                    {{-- Review button logic --}}
                                    <td>
                                        @if($item->game)
                                            @if($item->game->reviews->where('user_id', Auth::id())->isNotEmpty())
                                                <button class="button button-secondary" disabled>Already Reviewed</button>
                                            @else
                                                <a href="{{ route('reviews.create', $item->game->game_id) }}" class="button button-primary">Add Review</a>
                                            @endif
                                        @endif
                                    </td>

                                    {{-- Reporting logic --}}
                                    <td>
                                        @php
                                            $listingId = $listingByGame[$item->game->game_id] ?? null;
                                            $report = $listingId ? ($reportsByListing[$listingId] ?? null) : null;
                                        @endphp
                                        @if($listingId)
                                            @if($report)
                                                <div class="small text-white mb-2">Already reported.</div>
                                                <div class="small text-white">Status: {{ $report->status }}</div>
                                                @if($report->admin_note)
                                                    <div class="small">Admin note: {{ $report->admin_note }}</div>
                                                @endif
                                            @else
                                                <a href="{{ route('report.create', ['type' => 'listing', 'id' => $listingId]) }}" class="button button-report btn-sm">Report Listing</a>
                                            @endif
                                        @else
                                            <span class="text-muted small">Listing link unavailable</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
