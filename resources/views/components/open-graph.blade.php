{{--
    Open Graph Meta Tags Component
    
    Usage:
    <x-open-graph 
        title="Game Title"
        description="Game description"
        image="https://example.com/image.jpg"
        url="https://example.com/page"
        type="product"
    />
    
    Props:
    - title: Page title (required)
    - description: Page description (required)
    - image: Preview image URL (required for best results)
    - url: Canonical URL (required)
    - type: og:type (default: website)
    - twitterHandle: Twitter creator handle (optional)
--}}

@props([
    'title',
    'description', 
    'image' => null,
    'url' => null,
    'type' => 'website',
    'twitterHandle' => null
])

<!-- Open Graph Meta Tags for Social Media Sharing -->
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $url ?? request()->url() }}">

@if($image)
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
@endif

<!-- Twitter Card Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
@if($image)
    <meta name="twitter:image" content="{{ $image }}">
@endif
@if($twitterHandle)
    <meta name="twitter:creator" content="@{{ $twitterHandle }}">
@endif

<!-- Additional Meta Tags -->
<meta name="description" content="{{ $description }}">
<meta name="viewport" content="width=device-width, initial-scale=1">
