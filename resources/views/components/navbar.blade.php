<header class="nav">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">S</span> SchoolHub
        </a>

        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="nav-links" id="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('programs.index') }}" class="{{ request()->routeIs('programs.*') ? 'active' : '' }}">Programs</a></li>
            <li><a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">Teachers</a></li>
            <li><a href="{{ route('facilities.index') }}" class="{{ request()->routeIs('facilities.*') ? 'active' : '' }}">Facilities</a></li>
            <li><a href="{{ route('activities.index') }}" class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">Activities</a></li>
            <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a></li>
        </ul>
    </div>
</header>
