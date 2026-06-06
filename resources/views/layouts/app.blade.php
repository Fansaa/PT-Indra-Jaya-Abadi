<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PT Indra Jaya Abadi - Civil Work Specialist & Rental Heavy Equipment. Perusahaan kontraktor pekerjaan sipil, alat berat, dan konstruksi terpadu.">
    <title>@yield('title', 'PT Indra Jaya Abadi — Civil Work Specialist & Rental Heavy Equipment')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- NAVBAR --}}
    @include('components.navbar')

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('components.footer')

    {{-- LIGHTBOX --}}
    <div class="lightbox" id="lightbox">
        <button class="lightbox__close" id="lightbox-close">✕</button>
        <img class="lightbox__image" id="lightbox-img" src="" alt="Preview">
    </div>

    {{-- BACK TO TOP --}}
    <button class="back-to-top" aria-label="Back to top">
        <svg viewBox="0 0 24 24"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/></svg>
    </button>
</body>
</html>
