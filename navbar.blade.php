<nav class="navbar" role="navigation" aria-label="Main Navigation">
    <div class="navbar-left">
        <a href="{{ route('home') }}" class="navbar-brand">
            <span class="logo-container">
                <img src="{{ asset('logo.png') }}" alt="Gari Ghar Logo" class="logo-img">
            </span>
            <span class="brand-text">Gari Ghar</span>
        </a>
    </div>
    
    <div class="navbar-right">
        <div class="navbar-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('ads.index') }}" class="{{ request()->routeIs('ads.index') ? 'active' : '' }}">Browse Cars</a>
            <a href="{{ route('ads.create') }}" class="{{ request()->routeIs('ads.create') ? 'active' : '' }}">Post Ad</a>
            
            @auth
                <div class="user-dropdown">
                    <button class="dropdown-trigger">
                        <i class="fas fa-user-circle profile-icon"></i>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </button>
                    
                    <div class="dropdown-menu">
                        <div class="dropdown-header">
                            <span class="greeting">Hello,</span>
                            <span class="name">{{ Auth::user()->name }}</span>
                        </div>
                        
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="fas fa-id-card"></i>
                            <span>My Profile</span>
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login / Signup</a>
            @endauth
        </div>
        
        <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Theme">
            <span id="theme-toggle-icon" class="theme-toggle-icon">🌙</span>
        </button>
    </div>
</nav>
