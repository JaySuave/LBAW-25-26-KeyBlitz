@extends('layouts.app')

@section('title', 'FAQ - Frequently Asked Questions')

@section('content')
<div class="page-container">
    <div class="page-container">
        <div class="content-card">
            <h1>Frequently Asked Questions</h1>
            <p>Find quick answers about buying, selling, and managing your account on KeyBlitz.</p>
        </div>

        <div class="page-grid two-columns mt-3">
            <div>
                <div class="content-card mb-3">
                    <h4>How do I buy a game?</h4>
                    <p>Browse the games page, add a listing to your cart, and complete checkout with a valid payment method.</p>
                </div>

                <div class="content-card mb-3">
                    <h4>When do I receive my key?</h4>
                    <p>Your key is available immediately after successful payment and can be viewed under
                        @auth
                            <a href="{{ route('buyer.keys') }}">My Keys</a>.
                        @else
                            <em>My Keys</em> (available once you sign in).
                        @endauth
                    </p>
                </div>

                <div class="content-card mb-3">
                    <h4>What if a key does not work?</h4>
                    <p>Contact support with your order number; we will validate the issue and provide a replacement or refund.</p>
                </div>
            </div>

            <div>
                <div class="content-card mb-3">
                    <h4>I forgot my password</h4>
                    <p>Use the <a href="{{ route('password.request') }}">password reset</a> link to receive a recovery email.</p>
                </div>

                <div class="content-card mb-3">
                    <h4>How do I change my email?</h4>
                    <p>
                        @auth
                            Go to <a href="{{ route('profile.show') }}">My Profile</a> and update your account details.
                        @else
                            Sign in to update your details from <em>My Profile</em>.
                        @endauth
                    </p>
                </div>

                <div class="content-card mb-3">
                    <h4>How do I contact support?</h4>
                    <p>Visit the <a href="{{ route('contact') }}">contact page</a> for email, phone, and live chat availability.</p>
                </div>
            </div>
        </div>

        <div class="content-card" style="margin-top: 1rem;">
            <h4>Selling keys</h4>
            <p><strong>Who can list games?</strong><br>Verified sellers can create listings from the seller panel. Become a seller from your profile settings.</p>
            <p><strong>How are payouts handled?</strong><br>Funds are released after delivery confirmation and fraud checks. Add a payout method in your profile.</p>
        </div>
    </div>
</div>
@endsection
