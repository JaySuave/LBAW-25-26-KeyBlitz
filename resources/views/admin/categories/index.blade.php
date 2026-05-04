@extends('layouts.app')

@section('title', 'Manage Categories')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
@php
    $categoryCount = method_exists($categories, 'total') ? $categories->total() : $categories->count();
@endphp

<div class="page-container">
    <div class="admin-grid">
        <div class="content-card admin-panel">
            <div class="admin-hero">
                <div>
                    <h2>Manage Categories</h2>
                    <p class="muted">Keep your storefront taxonomy organized and up to date.</p>
                </div>
                <span class="admin-pill">{{ $categoryCount }} {{ \Illuminate\Support\Str::plural('category', $categoryCount) }}</span>
            </div>

            @if (session('success'))
                <div class="admin-alert success" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert error" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?? '—' }}</td>
                                <td>
                                    <div class="admin-action-group">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="button button-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button-report">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <p class="muted">No categories available yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        </div>

        <div class="content-card admin-create-card">
            <h3>Create Category</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-contrast" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-contrast">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="button button-secondary">Create category</button>
            </form>
        </div>
    </div>
</div>
@endsection
