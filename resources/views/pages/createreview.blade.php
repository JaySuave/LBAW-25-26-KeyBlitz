@extends('layouts.app')

@section('title', 'Add Review')

@section('content')
    <div class="reviews-page container mt-4">

        <h2>Add Review for <strong>{{ $game->title ?? $game->name ?? 'this game' }}</strong></h2>
        <p class="text-muted">Please share your experience with this game.</p>

        @push('styles')
        <link rel="stylesheet" href="{{ asset('css/reviews.css') }}">
        @endpush

        <form class="reviews-form" action="{{ route('reviews.store', ['gameId' => $game->game_id]) }}" method="POST">
            @csrf

            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <!-- Rating -->
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1–5) <span class="text-danger">*</span></label>
                <select name="rating" id="rating" class="form-select" required>
                    <option value="">Select rating...</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                            {{ $i }} ⭐
                        </option>
                    @endfor
                </select>

                @error('rating')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Review Comment -->
            <div class="mb-3">
                <label for="comment" class="form-label">Your Review <span class="text-danger">*</span></label>
                <textarea name="comment" id="comment" rows="5" class="form-control" placeholder="Write your thoughts..."
                    required>{{ old('comment') }}</textarea>

                @error('comment')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Submit & Cancel -->
            <button type="submit" class="button button-primary">
                Submit Review
            </button>

            <a href="{{ url()->previous() }}" class="button button-secondary ms-2">
                Cancel
            </a>
        </form>

    </div>
@endsection