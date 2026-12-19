<header class="navbar-wrapper">
    <div class="navbar-container">
        <!-- Logo / Brand -->
        <div class="navbar-brand">
            <a href="{{ route('home') }}" class="brand-link">
                MyPortofolio.
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="navbar-center" id="navbarMenu">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                Beranda
            </a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                Tentang
            </a>
            <a href="{{ route('education') }}" class="nav-link {{ request()->routeIs('education') ? 'active' : '' }}">
                Pendidikan
            </a>
            <a href="{{ route('experience') }}" class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}">
                Pengalaman
            </a>
            <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects', 'projects.show', 'projects.public.show') ? 'active' : '' }}">
                Proyek
            </a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}">
                Kontak
            </a>
        </nav>

        <!-- Right Side: Auth -->
        <div class="navbar-right">
            @auth
                <!-- Profile Dropdown -->
                <div class="profile-menu-container" id="profileMenuContainer">
                    <button type="button" class="profile-trigger" id="profileTriggerBtn" onclick="toggleProfileDropdown(event)" aria-expanded="false">
                        <span class="profile-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="profile-name">{{ Auth::user()->name }}</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                    <!-- Dropdown Content -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="dropdown-header">
                            <span class="dropdown-name">{{ Auth::user()->name }}</span>
                            <span class="dropdown-email">{{ Auth::user()->email }}</span>
                            <span style="display: inline-block; margin-top: 4px; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase; background: #e0e7ff; color: #3730a3;">
                                {{ Auth::user()->role ?? 'user' }}
                            </span>
                        </div>

                        <a href="{{ route('profile.saya') }}" class="dropdown-item">
                            My Profile (/post/profile-saya)
                        </a>

                        <a href="{{ route('post.dashboard') }}" class="dropdown-item">
                            Dashboard
                        </a>

                        <a href="{{ route('post.contacts.index') }}" class="dropdown-item">
                            Messages (Contacts)
                        </a>

                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('projects.index') }}" class="dropdown-item">
                                Project Manager
                            </a>
                        @endif

                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            Account Settings
                        </a>

                        <div class="dropdown-divider"></div>

                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-item-danger">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            @else
            <a href="{{ route('login') }}" class="btn-auth-login">Masuk</a>
            @endauth

            <!-- Mobile Hamburger Toggle -->
            <button class="mobile-toggle" type="button" onclick="toggleMobileNav()" aria-label="Toggle navigation" aria-controls="navbarMenu" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>
