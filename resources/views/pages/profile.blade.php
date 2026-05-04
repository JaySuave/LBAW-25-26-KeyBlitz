@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-container profile-shell">
    <div class="profile-header">
        <h1>Edit Profile</h1>
        <p>Manage your account details below.</p>
        <div class="profile-actions">
            <a href="{{ route('orders.index') }}" class="button button-outline">View Purchase History</a>
            <a href="{{ route('buyer.keys') }}" class="button button-outline">My Game Keys</a>
        </div>
    </div>

    @php
        $profile = Auth::user()->sellerProfile;
        $status = $profile->status ?? null;
        $statusLabel = $status ? ucfirst($status) : 'None';
    @endphp

    <article class="profile-card">
        <div class="profile-status-row">
            <h3>Seller Status <x-help-tip text="Sellers can create listings and sell game keys. Apply to become a seller and wait for admin approval (typically 24-48 hours)." /></h3>
            <div class="status-pill status-{{ ucfirst($status ?? 'None') }}">{{ $statusLabel }}</div>
        </div>
        <div class="profile-card-actions">
            @if(Auth::user()->isSeller())
                <a href="{{ route('seller.profile', Auth::user()->sellerProfile->seller_id) }}" class="button button-outline">View My Public Profile</a>
                <a href="{{ route('listing.mine') }}" class="button">Manage Listings</a>
            @elseif($status === 'pending')
                <span class="muted">Your request to become a seller is pending admin approval. <x-help-tip text="Admins review seller applications to ensure platform quality. You'll be notified via email once your application is reviewed." /></span>
            @elseif($status === 'rejected')
                <span class="muted">Your seller request was rejected. You can resubmit for review.</span>
                <form method="POST" action="{{ route('seller.create') }}">
                    @csrf
                    <button type="submit" class="button button-primary">Resubmit Request</button>
                </form>
            @else
                <span class="muted">Want to sell your own game keys on KeyBlitz? <x-help-tip text="No fees to apply! Sellers can set their own prices and discounts. You'll receive notifications for each sale." /></span>
                <form method="POST" action="{{ route('seller.create') }}">
                    @csrf
                    <button type="submit" class="button-primary">Become a Seller</button>
                </form>
            @endif
        </div>
    </article>

    <article class="profile-card">
        <h3>Profile Picture</h3>
        <div class="profile-avatar-row">
            <div class="profile-avatar-preview">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username }} avatar">
                @else
                    <div class="profile-avatar-fallback">{{ strtoupper(substr($user->username, 0, 1)) }}</div>
                @endif
            </div>

            <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="profile-avatar-form">
                @csrf
                <label for="avatar">Upload a new picture</label>
                <input type="file" name="avatar" id="avatar" accept="image/*" required>
                @error('avatar')
                    <span class="error">{{ $message }}</span>
                @enderror
                <button type="submit" class="button-secondary">Save Picture</button>
            </form>
        </div>
    </article>

    <article class="profile-card">
        <h3>{{ $user->username }}'s Profile</h3>
        <form class="profile-form" method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <fieldset>
                <label for="username">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" required>
                @error('username')
                    <span class="error">{{ $message }}</span>
                @enderror

                <label for="email">E-mail Address <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror

                <hr>
                <p class="hint">Leave password fields blank if you don't want to change it.</p>

                <label for="password">New Password</label>
                <input type="password" name="password" id="password">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror

                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation">
            </fieldset>

            <div class="profile-buttons">
                <button type="submit" class="button-secondary">Save Changes</button>
                <a href="{{ route('home') }}" class="button button-report">Cancel</a>
            </div>
        </form>
    </article>

    <article class="profile-card">
        <h3>Delete Account</h3>
        <div class="delete-block">
            <p>Deleting your account will close your listings, anonymize your reviews, and retain orders for records. This action cannot be undone.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button button-report">Delete my account</button>
            </form>
        </div>
    </article>
</div>
@endsection