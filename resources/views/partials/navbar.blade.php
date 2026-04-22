<header class="site-header">
    <div class="container">
        <nav class="navbar">
            <h2 class="logo">Fitness</h2>

            <div class="nav-right">
                <ul class="nav-links">
                    <li>
                        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active-link' : '' }}">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/service') }}" class="{{ request()->is('service') ? 'active-link' : '' }}">
                            Service
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active-link' : '' }}">
                            Contact
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active-link' : '' }}">
                            About
                        </a>
                    </li>
                </ul>

                @guest
                    <a href="{{ url('/register') }}" class="btn-primary nav-join-btn">
                        Join Now
                    </a>
                @endguest

                @auth
                    <div class="profile-dropdown">
                        <button class="profile-toggle" type="button" id="profileToggle">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="user-meta">
                                <span class="user-meta-label">My Account</span>
                                <strong>{{ auth()->user()->name }}</strong>
                            </div>
                            <i class="fa-solid fa-chevron-down dropdown-icon"></i>
                        </button>

                        <div class="dropdown-menu" id="profileDropdown">
                            <a href="{{ route('profile') }}" class="dropdown-item">
                                <i class="fa-regular fa-user"></i>
                                <span>Profile</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout-item">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </nav>
    </div>
</header>