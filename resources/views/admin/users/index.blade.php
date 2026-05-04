@extends('layouts.app')

@section('title', 'Manage Users')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
@php
    $userCount = method_exists($users, 'total') ? $users->total() : $users->count();
@endphp

<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Manage Users</h2>
                <p class="muted">Overview of registered members and their seller applications.</p>
            </div>
            <span class="admin-pill">{{ $userCount }} {{ \Illuminate\Support\Str::plural('member', $userCount) }}</span>
        </div>

        @if(session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Seller Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        @php
                            $role = $user->admin ? 'Admin' : (($user->sellerProfile && $user->sellerProfile->status === 'approved') ? 'Seller' : 'User');
                            $status = $user->sellerProfile->status ?? 'not applied';
                        @endphp
                        <tr>
                            <td>#{{ $user->user_id }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $role }}</td>
                            <td>
                                <span class="admin-status-pill {{ \Illuminate\Support\Str::slug($status, '-') }}">
                                    {{ \Illuminate\Support\Str::headline($status) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-action-group">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="button button-secondary">Edit</a>

                                    @if($status === 'pending')
                                        <form action="{{ route('admin.users.approveSeller', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="button button-primary">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.users.rejectSeller', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="button button-outline">Reject</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-report" onclick="return confirm('Delete this user?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</div>
@endsection