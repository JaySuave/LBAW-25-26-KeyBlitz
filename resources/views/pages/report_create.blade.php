@extends('layouts.app')

@section('title', 'Report Content')

@section('content')
<div class="row">
    <div class="column column-60 column-offset-20">
        <h1>Report Content <x-help-tip text="Reports are reviewed by admins. False reports may result in account suspension. Response time: 24-48 hours." /></h1>
        <p>You are reporting: <strong>{{ $targetName }}</strong></p>
        
        <div class="content-card">
        <form method="POST" action="{{ route('report.store') }}" class="report-form">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="id" value="{{ $id }}">
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <label for="reason">Reason for reporting <span class="text-danger">*</span> <x-help-tip text="Fraud: Fake keys or scams. Inappropriate: Offensive content. Wrong Information: Misleading details. Choose the most accurate reason." /></label>
            <select name="reason" id="reason" required class="form-contrast">
                <option value="" disabled {{ old('reason') ? '' : 'selected' }}>Select a reason...</option>
                <option value="Fraud" {{ old('reason') === 'Fraud' ? 'selected' : '' }}>Fraud / Scam</option>
                <option value="Inappropriate" {{ old('reason') === 'Inappropriate' ? 'selected' : '' }}>Inappropriate Content</option>
                <option value="Wrong Information" {{ old('reason') === 'Wrong Information' ? 'selected' : '' }}>Incorrect Information</option>
                <option value="Other" {{ old('reason') === 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            @error('reason')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <div class="mb-3">
                <label class="form-label">Additional details <x-help-tip text="Provide specific evidence or context to help admins review your report faster. Include order IDs or screenshots if relevant." /></label>
                <textarea name="user_note" class="form-contrast" rows="3">{{ old('user_note') }}</textarea>
                @error('user_note')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="clearfix" style="margin-top: 2rem;">
                <button type="submit" class="button button-report">Submit Report</button>
                <a href="{{ url()->previous() }}" class="button button-secondary float-right">Cancel</a>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection