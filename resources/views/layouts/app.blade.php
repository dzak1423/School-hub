<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SchoolHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/schoolhub.css') }}">
</head>
<body>
    @include('components.navbar')

    <main>
        @if (session('success'))
            <div class="container" style="padding-top:1.2rem"><div class="flash" role="status">{{ session('success') }}</div></div>
        @endif

        @yield('content')
    </main>

    @include('components.footer')

    <script>
        document.getElementById('nav-toggle')?.addEventListener('click', function () {
            document.getElementById('nav-links').classList.toggle('open');
        });
    </script>
</body>
</html>
