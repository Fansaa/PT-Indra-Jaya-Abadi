<header id="site-nav" class="fixed top-0 inset-x-0 z-50 transition-colors duration-300">
    <nav class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <span class="w-7 h-7 bg-primary rounded"></span>
            <span class="text-white font-bold tracking-wide">{{ setting('company_name') }}</span>
        </a>
        <div class="hidden md:flex items-center gap-6 text-sm text-white/85">
            <a href="{{ url('/#services') }}">{{ __('messages.nav.services') }}</a>
            <a href="{{ url('/projects') }}">{{ __('messages.nav.projects') }}</a>
            <a href="{{ url('/gallery') }}">{{ __('messages.nav.gallery') }}</a>
            <a href="{{ url('/equipment') }}">{{ __('messages.nav.equipment') }}</a>
            <a href="{{ url('/#contact') }}" class="bg-primary text-black px-4 py-2 rounded font-bold">{{ __('messages.nav.contact') }}</a>
            <span class="flex gap-2 text-xs">
                <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale()==='id' ? 'text-primary' : '' }}">ID</a>
                <span>|</span>
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale()==='en' ? 'text-primary' : '' }}">EN</a>
            </span>
        </div>
        <button id="nav-toggle" class="md:hidden text-white">☰</button>
    </nav>
    <div id="mobile-menu" class="md:hidden hidden bg-navy-dark px-5 py-4 flex-col gap-3">
        <a href="{{ url('/#services') }}" class="block text-white py-1">{{ __('messages.nav.services') }}</a>
        <a href="{{ url('/projects') }}" class="block text-white py-1">{{ __('messages.nav.projects') }}</a>
        <a href="{{ url('/gallery') }}" class="block text-white py-1">{{ __('messages.nav.gallery') }}</a>
        <a href="{{ url('/equipment') }}" class="block text-white py-1">{{ __('messages.nav.equipment') }}</a>
        <a href="{{ url('/#contact') }}" class="block text-primary py-1">{{ __('messages.nav.contact') }}</a>
    </div>
</header>
