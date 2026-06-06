<header id="site-nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <nav class="max-w-7xl mx-auto px-5 py-3 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo_main.png') }}" alt="{{ setting('company_name') }}" class="h-10 w-auto">
        </a>
        <div class="hidden lg:flex items-center gap-5 text-sm text-white/90">
            <a href="{{ url('/') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.home') }}</a>
            <a href="{{ url('/about') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.about') }}</a>
            <a href="{{ url('/#services') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.services') }}</a>
            <a href="{{ url('/projects') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.projects') }}</a>
            <a href="{{ url('/gallery') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.gallery') }}</a>
            <a href="{{ url('/equipment') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.equipment') }}</a>
            <a href="{{ url('/#contact') }}" class="bg-primary text-black px-4 py-2 rounded font-bold hover:bg-yellow-400 transition-colors">{{ __('messages.nav.contact') }}</a>
            <span class="flex gap-1 text-xs border border-white/30 rounded px-2 py-1">
                <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale()==='id' ? 'text-primary font-bold' : 'text-white/70 hover:text-white' }}">ID</a>
                <span class="text-white/30">|</span>
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale()==='en' ? 'text-primary font-bold' : 'text-white/70 hover:text-white' }}">EN</a>
            </span>
        </div>
        <button id="nav-toggle" class="lg:hidden text-white text-2xl leading-none">☰</button>
    </nav>
    <div id="mobile-menu" class="lg:hidden hidden bg-navy-dark/95 backdrop-blur-md px-5 py-4 flex-col gap-3 border-t border-white/10">
        <a href="{{ url('/') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.home') }}</a>
        <a href="{{ url('/about') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.about') }}</a>
        <a href="{{ url('/#services') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.services') }}</a>
        <a href="{{ url('/projects') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.projects') }}</a>
        <a href="{{ url('/gallery') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.gallery') }}</a>
        <a href="{{ url('/equipment') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.equipment') }}</a>
        <a href="{{ url('/#contact') }}" class="block text-primary font-bold py-2">{{ __('messages.nav.contact') }}</a>
        <div class="flex gap-2 pt-2 border-t border-white/10">
            <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale()==='id' ? 'text-primary font-bold' : 'text-white/50' }} text-sm">ID</a>
            <span class="text-white/30 text-sm">|</span>
            <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale()==='en' ? 'text-primary font-bold' : 'text-white/50' }} text-sm">EN</a>
        </div>
    </div>
</header>
