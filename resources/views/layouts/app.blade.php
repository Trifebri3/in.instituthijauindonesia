<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IN — Institut Hijau Indonesia | Portal Satu Pintu Layanan & Aplikasi')</title>
    <meta name="description" content="@yield('meta_description', 'IN — Institut Hijau Indonesia (in.instituthijauindonesia.or.id) adalah portal satu pintu layanan digital dan ekosistem aplikasi Institut Hijau Indonesia: E-Learning IHI, Portal Program, Green Forum, Portal Alumni, CARE Institute, dan dukungan DTI.')">
    <meta name="keywords" content="@yield('meta_keywords', 'IN Institut Hijau Indonesia, satu pintu IHI, portal layanan IHI, aplikasi Institut Hijau Indonesia, in.instituthijauindonesia.or.id, E-Learning IHI, Portal Program IHI, Green Forum IHI, Portal Alumni IHI, CARE Institute, SSO Institut Hijau Indonesia')">
    <meta name="author" content="Institut Hijau Indonesia — Digital Technology & Innovation">
    <meta name="robots" content="@yield('meta_robots', request()->is('admin*', 'login*') ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- GEO & Regional Indonesia Metadata -->
    <meta name="language" content="Indonesian">
    <meta name="geo.region" content="ID-JK">
    <meta name="geo.placename" content="Jakarta Selatan, DKI Jakarta, Indonesia">
    <meta name="geo.position" content="-6.2925;106.8295">
    <meta name="ICBM" content="-6.2925, 106.8295">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="IN — Institut Hijau Indonesia">
    <meta property="og:title" content="@yield('title', 'IN — Institut Hijau Indonesia | Portal Satu Pintu Layanan & Aplikasi')">
    <meta property="og:description" content="@yield('meta_description', 'Portal satu pintu layanan digital dan ekosistem aplikasi Institut Hijau Indonesia: E-Learning, Portal Program, Green Forum, Portal Alumni, dan CARE Institute.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('logo/logoin.PNG') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'IN — Institut Hijau Indonesia | Portal Satu Pintu Layanan & Aplikasi')">
    <meta name="twitter:description" content="@yield('meta_description', 'Portal satu pintu layanan digital dan ekosistem aplikasi Institut Hijau Indonesia.')">
    <meta name="twitter:image" content="{{ asset('logo/logoin.PNG') }}">

    <link rel="icon" type="image/png" href="{{ asset('logo/logoin.PNG') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo/logoin.PNG') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
    @stack('seo')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @yield('content')
</body>
</html>
