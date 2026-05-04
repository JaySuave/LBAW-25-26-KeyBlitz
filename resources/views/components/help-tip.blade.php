{{--
    Reusable contextual help tooltip component
    
    Usage:
    <x-help-tip text="Your helpful message here" />
    <x-help-tip text="Your message" position="bottom" />
    
    Props:
    - text: The tooltip message (required)
    - position: top (default), bottom, left, right
--}}

@props(['text', 'position' => 'top'])

<span class="help-tooltip {{ $position !== 'top' ? 'tooltip-' . $position : '' }}" aria-label="Help information">
    ?
    <span class="tooltip-text">{{ $text }}</span>
</span>
