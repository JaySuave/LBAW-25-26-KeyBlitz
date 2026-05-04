@extends('layouts.app')

@section('title', 'Edit Category')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Edit Category</h2>
                <p class="muted">Adjust the taxonomy so games stay discoverable.</p>
            </div>
            <span class="admin-pill">{{ $category->name }}</span>
        </div>

        @if ($errors->any())
            <div class="admin-alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <div class="form-group">
                <label for="name">Name <span class="text-danger">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="form-contrast" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" class="form-contrast">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="admin-action-group">
                <button type="submit" class="button button-primary">Save changes</button>
                <a href="{{ route('admin.categories.index') }}" class="button button-secondary">Back to categories</a>
            </div>
        </form>
    </div>
</div>
@endsection
