@props(['title' => null, 'seo' => null])
<title>{{ $seo['title'] ?? ($title ? $title.' · Tenantism' : 'Tenantism') }}</title>
@unless ($seo['indexable'] ?? false)
    <meta name="robots" content="noindex, follow">
@endunless
@if ($seo)
    <meta name="description" content="{{ $seo['description'] }}">
    @if ($seo['canonical'])
        <link rel="canonical" href="{{ $seo['canonical'] }}">
        <meta property="og:url" content="{{ $seo['og_url'] ?? $seo['canonical'] }}">
    @endif
    <meta property="og:site_name" content="Tenantism">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:title" content="{{ $seo['og_title'] ?? $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['og_description'] ?? $seo['description'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo['twitter_title'] ?? $seo['og_title'] ?? $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['twitter_description'] ?? $seo['og_description'] ?? $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['twitter_image'] ?? $seo['image'] }}">
    @foreach ($seo['schema'] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) !!}</script>
    @endforeach
@endif
