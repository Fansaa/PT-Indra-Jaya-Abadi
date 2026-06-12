<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.analytics')
    <title>@yield('title', setting('company_name'))</title>
    <meta name="description" content="@yield('meta', setting('tagline'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    {{-- Open Graph / Social --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', setting('company_name'))">
    <meta property="og:description" content="@yield('meta', setting('tagline'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:site_name" content="{{ setting('company_name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', setting('company_name'))">
    <meta name="twitter:description" content="@yield('meta', setting('tagline'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">

    {{-- hreflang bilingual --}}
    <link rel="alternate" hreflang="id" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    {{-- JSON-LD LocalBusiness --}}
    <script type="application/ld+json">{!! json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'LocalBusiness',
        'name'        => setting('company_name'),
        'description' => setting('tagline'),
        'url'         => config('app.url'),
        'logo'        => asset('images/logo.png'),
        'image'       => asset('images/og-image.jpg'),
        'telephone'   => setting('phone'),
        'email'       => setting('email'),
        'address'     => [
            '@type'         => 'PostalAddress',
            'streetAddress' => setting('address'),
            'addressRegion' => 'Banten',
            'addressCountry'=> 'ID',
        ],
        'foundingDate' => '2006',
        'sameAs'       => [],
    ], JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_PRETTY_PRINT) !!}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700;900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700;900&display=swap"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @include('partials.navbar')
    <main>@yield('content')</main>
    @include('partials.footer')
    @stack('modals')
    <script>document.querySelectorAll('.js-email').forEach(function(el){el.textContent=el.dataset.u+'@'+el.dataset.d;});</script>
</body>
</html>
