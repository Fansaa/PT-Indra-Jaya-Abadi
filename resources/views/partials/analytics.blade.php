@php($gscVerification = config('analytics.gsc_verification'))
@if($gscVerification)
    <meta name="google-site-verification" content="{{ $gscVerification }}">
@endif

@php($gaId = config('analytics.ga_id'))
@if($gaId && !config('app.debug'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
    </script>
@endif
