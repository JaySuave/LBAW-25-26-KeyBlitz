@extends('layouts.app')

@section('title', 'Edit Review')

@section('content')
    <div class="reviews-page container mt-4">

        <h2>Edit Review for <strong>{{ $review->game->title }}</strong></h2>
        <p class="text-muted">Update your review for this game.</p>

        @push('styles')
        <link rel="stylesheet" href="{{ asset('css/reviews.css') }}">
        @endpush

        <form class="reviews-form" action="{{ route('reviews.update', $review->review_id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>
            
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1–5) <span class="text-danger">*</span></label>
                <select name="rating" id="rating" class="form-select" required>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating', $review->score) == $i ? 'selected' : '' }}>
                            {{ $i }} ⭐
                        </option>
                    @endfor
                </select>

                @error('rating')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="comment" class="form-label">Your Review <span class="text-danger">*</span></label>
                <textarea name="comment" id="comment" rows="5" class="form-control" required>{{ old('comment', $review->text) }}</textarea>

                @error('comment')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="button button-primary">
                Update Review
            </button>

            <a href="{{ route('games.show', $review->game_id) }}" class="button button-secondary ms-2">
                Cancel
            </a>
        </form>

    </div>
@endsection