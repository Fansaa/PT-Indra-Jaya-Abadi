<header id="site-nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <nav class="max-w-7xl mx-auto px-5 py-3 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="{{ setting('company_name') }}" class="h-12 w-auto">
        </a>
        <div class="hidden lg:flex items-center gap-5 text-sm text-white/90">
            <a href="{{ url('/') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.home') }}</a>
            <a href="{{ url('/about') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.about') }}</a>
            <a href="{{ url('/services') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.work') }}</a>
            <a href="{{ url('/projects') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.projects') }}</a>
            <a href="{{ url('/gallery') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.gallery') }}</a>
            <a href="{{ url('/experience') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.experience') }}</a>

            {{-- Language flag dropdown --}}
            <div class="relative ml-8" id="lang-dropdown-wrap">
                <button id="lang-btn" onclick="toggleLangDropdown()" class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-lg border border-white/20 hover:border-primary hover:bg-white/10 transition-all">
                    @if(app()->getLocale() === 'id')
                        <x-flag-id class="w-9 h-6 rounded shadow" />
                    @else
                        <x-flag-en class="w-9 h-6 rounded shadow" />
                    @endif
                    <svg class="w-3.5 h-3.5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="lang-dropdown" class="hidden absolute right-0 top-full mt-2 bg-navy-dark border border-white/10 rounded-xl shadow-xl overflow-hidden min-w-[140px]">
                    <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 transition-colors {{ app()->getLocale()==='id' ? 'bg-white/5' : '' }}">
                        <x-flag-id class="w-6 h-4 rounded-sm" />
                        <span class="text-white text-sm font-medium">Indonesia</span>
                        @if(app()->getLocale()==='id') <span class="ml-auto text-primary text-xs">✓</span> @endif
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 transition-colors {{ app()->getLocale()==='en' ? 'bg-white/5' : '' }}">
                        <x-flag-en class="w-6 h-4 rounded-sm" />
                        <span class="text-white text-sm font-medium">English</span>
                        @if(app()->getLocale()==='en') <span class="ml-auto text-primary text-xs">✓</span> @endif
                    </a>
                </div>
            </div>
        </div>
        <button id="nav-toggle" class="lg:hidden text-white text-2xl leading-none">☰</button>
    </nav>
    <div id="mobile-menu" class="lg:hidden hidden bg-navy-dark/95 backdrop-blur-md px-5 py-4 border-t border-white/10">
        <a href="{{ url('/') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.home') }}</a>
        <a href="{{ url('/about') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.about') }}</a>
        <a href="{{ url('/services') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.work') }}</a>
        <a href="{{ url('/projects') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.projects') }}</a>
        <a href="{{ url('/gallery') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.gallery') }}</a>
        <a href="{{ url('/experience') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.experience') }}</a>
        <div class="flex gap-3 pt-2 border-t border-white/10">
            <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-2 {{ app()->getLocale()==='id' ? 'opacity-100' : 'opacity-50' }}">
                <x-flag-id class="w-6 h-4 rounded-sm" />
                <span class="text-white text-sm">ID</span>
            </a>
            <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-2 {{ app()->getLocale()==='en' ? 'opacity-100' : 'opacity-50' }}">
                <x-flag-en class="w-6 h-4 rounded-sm" />
                <span class="text-white text-sm">EN</span>
            </a>
        </div>
    </div>
</header>

<script>
function toggleLangDropdown() {
    document.getElementById('lang-dropdown').classList.toggle('hidden');
}
document.addEventListener('click', function(e) {
    if (!document.getElementById('lang-dropdown-wrap').contains(e.target)) {
        document.getElementById('lang-dropdown').classList.add('hidden');
    }
});
</script>
