<nav class="navbar" id="navbar">
    <div class="container">
        <div class="navbar__inner">
            <a href="{{ route('home') }}" class="navbar__logo">
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="50" cy="50" rx="40" ry="35" fill="none" stroke="#ff7e1c" stroke-width="3" transform="rotate(-20 50 50)"/>
                    <ellipse cx="50" cy="50" rx="40" ry="35" fill="none" stroke="#ff9a4d" stroke-width="2" transform="rotate(20 50 50)"/>
                    <line x1="15" y1="50" x2="85" y2="42" stroke="#ff7e1c" stroke-width="2.5"/>
                    <line x1="15" y1="56" x2="85" y2="48" stroke="#ff9a4d" stroke-width="2"/>
                    <line x1="15" y1="62" x2="85" y2="54" stroke="#ffb87a" stroke-width="1.5"/>
                </svg>
                <div class="navbar__logo-text">
                    PT Indra Jaya Abadi
                    <span>Civil Work Specialist</span>
                </div>
            </a>

            <ul class="navbar__menu">
                <li><a href="{{ route('home') }}" class="navbar__link {{ request()->routeIs('home') ? 'navbar__link--active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="navbar__link {{ request()->routeIs('about') ? 'navbar__link--active' : '' }}">About</a></li>
                <li><a href="{{ route('projects') }}" class="navbar__link {{ request()->routeIs('projects') ? 'navbar__link--active' : '' }}">Projects</a></li>
                <li><a href="{{ route('equipments') }}" class="navbar__link {{ request()->routeIs('equipments') ? 'navbar__link--active' : '' }}">Equipments</a></li>
                <li><a href="{{ route('gallery') }}" class="navbar__link {{ request()->routeIs('gallery') ? 'navbar__link--active' : '' }}">Gallery</a></li>
            </ul>

            <a href="{{ route('contact') }}" class="btn btn--primary navbar__cta">Contact Us</a>

            <button class="navbar__toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="navbar__mobile-menu">
        <a href="{{ route('home') }}" class="navbar__mobile-link {{ request()->routeIs('home') ? 'navbar__mobile-link--active' : '' }}">Home</a>
        <a href="{{ route('about') }}" class="navbar__mobile-link {{ request()->routeIs('about') ? 'navbar__mobile-link--active' : '' }}">About</a>
        <a href="{{ route('projects') }}" class="navbar__mobile-link {{ request()->routeIs('projects') ? 'navbar__mobile-link--active' : '' }}">Projects</a>
        <a href="{{ route('equipments') }}" class="navbar__mobile-link {{ request()->routeIs('equipments') ? 'navbar__mobile-link--active' : '' }}">Equipments</a>
        <a href="{{ route('gallery') }}" class="navbar__mobile-link {{ request()->routeIs('gallery') ? 'navbar__mobile-link--active' : '' }}">Gallery</a>
        <a href="{{ route('contact') }}" class="navbar__mobile-link {{ request()->routeIs('contact') ? 'navbar__mobile-link--active' : '' }}">Contact Us</a>
    </div>
</nav>
