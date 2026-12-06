<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SchoolHub Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/schoolhub.css') }}">
</head>
<body>
<div class="admin">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}" class="brand"><span class="brand-mark">S</span> SchoolHub</a>
        <small>Management Area</small>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.programs.index') }}" class="{{ request()->is('admin/programs*') ? 'active' : '' }}"><i class="fa-solid fa-book-open"></i> Programs</a>
            <a href="{{ route('admin.teachers.index') }}" class="{{ request()->is('admin/teachers*') ? 'active' : '' }}"><i class="fa-solid fa-chalkboard-user"></i> Teachers</a>
            <a href="{{ route('admin.facilities.index') }}" class="{{ request()->is('admin/facilities*') ? 'active' : '' }}"><i class="fa-solid fa-school"></i> Facilities</a>
            <a href="{{ route('admin.activities.index') }}" class="{{ request()->is('admin/activities*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-days"></i> Activities</a>
            <a href="{{ route('admin.posts.index') }}" class="{{ request()->is('admin/posts*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper"></i> Posts</a>
            <div class="sep"></div>
            <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat website</a>
        </nav>
    </aside>

    <div class="main">
        <div class="warn"><i class="fa-solid fa-triangle-exclamation"></i> Area ini hanya untuk pembelajaran. Tidak ada login, jadi jangan dipakai untuk data sungguhan.</div>

        @if (session('success'))
            <div class="flash" role="status">{{ session('success') }}</div>
        @endif

        <div class="topbar">
            <h1>@yield('heading')</h1>
            <div>@yield('actions')</div>
        </div>

        @yield('content')
    </div>
</div>
</body>
</html>
