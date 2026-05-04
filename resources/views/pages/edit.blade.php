@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/listings.css') }}">
@endpush

@section('content')
<div class="page-container">

    <div class="content-card">
    <h1 class="mb-3">Edit Listing</h1>

    @if($errors->any())
        <div class="alert alert-danger mt-3">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('listing.update', $listing->listing_id) }}" method="POST" class="mt-3">
        @csrf
        
        <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

        <div class="mb-3">
            <label class="form-label">Game</label>
            <input type="text" class="form-control form-contrast" value="{{ $listing->game->title }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Price ($) <span class="text-danger">*</span></label>
            <input type="number" name="price" class="form-control form-contrast" value="{{ $listing->price }}" step="0.01" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Discount (%)</label>
            <input type="number" name="discount_percent" class="form-control" value="{{ old('discount_percent', $listing->discount_percent ?? 0) }}" step="1" min="0" max="100">
            <small class="text-muted">Set to 0 to remove the discount.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control form-contrast">
                <option value="Ongoing" {{ $listing->status == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                <option value="Closed" {{ $listing->status == 'Closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Add Keys (one per line)</label>
            <textarea name="keys" class="form-control form-contrast" rows="4" placeholder="Paste new keys here"></textarea>
            <small class="listing-help">Existing keys stay. Region reused from current listing (or Global if none).</small>
        </div>

        <button type="submit" class="button button-secondary">Save Changes</button>
    </form>

</div>

</div>
@endsection
