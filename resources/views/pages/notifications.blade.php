@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('title', 'Notifications')

@section('content')
<div class="content-card">
    <div class="notifications-header">
        <h1>Notifications</h1>
        <p class="muted">Review your latest alerts. Marking them as read will clear them.</p>
    </div>

    @if($notifications->isEmpty())
        <div class="empty-text">You have no notifications.</div>
    @else
        <ul class="notifications-list">
            @foreach($notifications as $note)
                <li class="notification-item {{ $note->read ? 'is-read' : 'is-unread' }}">
                    <div class="notification-main">
                        <div class="notification-body">
                            <strong class="notification-title">{{ $note->message ?? 'Notification' }}</strong>
                            <div class="notification-type muted">Type: {{ $note->type }}</div>
                        </div>
                        <div class="notification-meta muted">{{ optional($note->date)->diffForHumans() }}</div>
                    </div>

                    <div class="notification-actions">
                        @if(!$note->read)
                            <form method="POST" action="{{ route('notifications.read.one', $note->notification_id) }}">
                                @csrf
                                <button type="submit" class="button button-small button-outline">Mark as read</button>
                            </form>
                        @else
                            <span class="muted small">Read</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-1">
            <form method="POST" action="{{ route('notifications.read') }}">
                @csrf
                <button type="submit" class="button button-secondary button-small mark-all-btn">Mark all as read</button>
            </form>
        </div>

        <div class="pagination-wrap">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
