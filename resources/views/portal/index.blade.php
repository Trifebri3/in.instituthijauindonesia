@extends('layouts.app')

@section('title', 'IN — Institut Hijau Indonesia | Portal Satu Pintu Layanan & Aplikasi')
@section('meta_description', 'Portal satu pintu resmi Institut Hijau Indonesia (in.instituthijauindonesia.or.id) untuk mengakses E-Learning IHI, Portal Program, Green Forum, Portal Alumni, CARE Institute, dan layanan digital terpadu.')
@section('canonical', rtrim(config('app.url', 'https://in.instituthijauindonesia.or.id'), '/') . '/')

@push('seo')
@php
    $baseUrl = rtrim(config('app.url', 'https://in.instituthijauindonesia.or.id'), '/');
    $publicAppItems = $applications->whereIn('visibility', ['public_only', 'both'])->values()->map(function ($app, $idx) {
        return [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $app->name,
            'description' => $app->tagline ?: $app->description,
            'url' => $app->url,
        ];
    })->all();

    $jsonLdGraph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $baseUrl . '/#organization',
                'name' => 'Institut Hijau Indonesia',
                'alternateName' => ['IHI', 'IN Institut Hijau Indonesia'],
                'url' => 'https://instituthijauindonesia.or.id',
                'logo' => asset('logo/logoin.PNG'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jalan Palapa XVII Nomor 3',
                    'addressLocality' => 'Jakarta Selatan',
                    'addressRegion' => 'DKI Jakarta',
                    'addressCountry' => 'ID',
                ],
                'sameAs' => [
                    'https://instituthijauindonesia.or.id',
                    'https://program.instituthijauindonesia.or.id',
                    'https://e-learning.instituthijauindonesia.or.id',
                    'https://forum.instituthijauindonesia.or.id',
                    'https://alumni.instituthijauindonesia.or.id',
                    'https://care.instituthijauindonesia.or.id',
                    'https://dti.instituthijauindonesia.or.id',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $baseUrl . '/#website',
                'name' => 'IN — Institut Hijau Indonesia (Portal Satu Pintu)',
                'url' => $baseUrl . '/',
                'inLanguage' => 'id-ID',
                'publisher' => ['@id' => $baseUrl . '/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $baseUrl . '/?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type' => 'ItemList',
                'name' => 'Direktori Aplikasi & Layanan Digital Institut Hijau Indonesia',
                'itemListElement' => $publicAppItems,
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Apa itu IN — Institut Hijau Indonesia (in.instituthijauindonesia.or.id)?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'IN adalah gerbang digital satu pintu (Smart Digital Access Portal) Institut Hijau Indonesia untuk mengakses seluruh aplikasi dan layanan seperti E-Learning IHI, Portal Program, Green Forum, Portal Alumni, CARE Institute, serta layanan internal civitas.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Aplikasi apa saja yang tersedia di Portal Satu Pintu IHI?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Pengguna dapat mengakses E-Learning IHI (LMS), Portal Program IHI, Green Forum IHI, Portal Alumni IHI, CARE Institute, serta layanan bantuan WhatsApp dan Pusat Panduan DTI.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara masuk ke aplikasi Institut Hijau Indonesia?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Buka in.instituthijauindonesia.or.id, pilih aplikasi yang diinginkan, atau masuk menggunakan Google Sign-In / akun Portal Program (program.instituthijauindonesia.or.id) untuk akses terintegrasi.',
                        ],
                    ],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLdGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $isInternalMode = $activeMode === 'internal';
    $knownAppLogos = [
        'elearning', 'program', 'forum', 'alumni', 'care',
        'kmo', 'meet', 'shortlin', 'dti',
        'whatsapp-layanan',
    ];
    $appImageLogos = [
        'care' => 'logo/logocare.PNG',
        'elearning' => 'logo/logoelearning.PNG',
        'forum' => 'logo/logogreenforum.PNG',
        'program' => 'logo/logoprogram.PNG',
        'meet' => 'logo/logomeet.PNG',
        'kmo' => 'logo/logokmo.PNG',
    ];
    $totalApps = $applications->count();
@endphp

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="min-h-screen flex flex-col bg-[#f1f6f3] text-slate-900 relative overflow-x-hidden">
    <!-- Subtle Ambient Eco Glow -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl"></div>
        <div class="absolute top-1/3 -left-32 w-80 h-80 rounded-full bg-teal-200/25 blur-3xl"></div>
    </div>

    <!-- Sticky Glass Header (Mobile & Desktop) -->
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-emerald-900/10">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-3">
            <a href="{{ route('portal.home') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('logo/logoin.PNG') }}" alt="IN Institut Hijau Indonesia" class="w-8 h-8 sm:w-9 sm:h-9 object-contain rounded-xl bg-emerald-50 p-0.5 border border-emerald-200/60 shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold text-sm sm:text-base tracking-tight text-emerald-950">IN.</span>
                        <span class="font-bold text-xs sm:text-sm text-emerald-900 truncate">Institut Hijau Indonesia</span>
                    </div>
                    <div class="hidden sm:block text-[10px] text-emerald-700/80 font-medium">One Institution &middot; One Digital Gateway</div>
                </div>
            </a>

            <div class="flex items-center gap-2 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $isInternalMode ? 'bg-emerald-950 text-emerald-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isInternalMode ? 'bg-emerald-400' : 'bg-emerald-500' }}"></span>
                    {{ $isInternalMode ? 'Internal Mode' : 'Public Mode' }}
                </span>

                @if($user && $canSwitchToInternal)
                    <form action="{{ route('portal.mode.switch') }}" method="POST" class="inline-flex items-center rounded-xl p-0.5 bg-emerald-950/5 border border-emerald-900/10">
                        @csrf
                        <button type="submit" name="mode" value="internal"
                            class="px-2 sm:px-2.5 py-1 rounded-lg text-[11px] font-semibold transition {{ $isInternalMode ? 'bg-emerald-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            Internal
                        </button>
                        <button type="submit" name="mode" value="public"
                            class="px-2 sm:px-2.5 py-1 rounded-lg text-[11px] font-semibold transition {{ !$isInternalMode ? 'bg-white text-emerald-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            Public
                        </button>
                    </form>
                @endif

                @if($user && $user->isInternalAdmin())
                    <a href="{{ route('admin.index') }}" class="hidden sm:inline-flex px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 transition">
                        Admin
                    </a>
                @endif

                @if($user)
                    <div class="flex items-center gap-2 pl-2 border-l border-emerald-900/10">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-7 h-7 rounded-full object-cover ring-2 ring-emerald-500/30">
                        @else
                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-900 flex items-center justify-center text-[11px] font-bold">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <span class="hidden sm:inline text-xs font-bold text-slate-700 max-w-[140px] truncate">{{ $user->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-200 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('auth.google') }}" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-xs font-bold bg-[#053b2c] text-white hover:bg-emerald-900 shadow-sm transition">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81Z"/></svg>
                        <span class="hidden xs:inline sm:inline">Masuk dengan Google</span>
                        <span class="xs:hidden sm:hidden">Masuk</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="relative z-10 flex-1 max-w-[1400px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-7 flex flex-col lg:flex-row gap-6 lg:gap-8">
        <!-- Desktop Forest Sidebar (Hidden on Mobile for clean HP experience) -->
        <aside class="hidden lg:block w-64 shrink-0">
            <div class="rounded-3xl bg-gradient-to-b from-[#043628] via-[#064332] to-[#042b20] text-white p-5 shadow-xl border border-emerald-800/40 flex flex-col gap-6 sticky top-24 relative overflow-hidden">
                <!-- Botanical Leaf Watermark -->
                <svg class="pointer-events-none absolute -bottom-10 -right-10 w-44 h-44 text-emerald-400/10" viewBox="0 0 120 120" fill="currentColor">
                    <path d="M60 10C30 10 12 35 12 65C12 92 38 110 60 110C82 110 108 92 108 65C108 35 90 10 60 10ZM60 95V35M60 65L82 48M60 76L38 59" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/>
                </svg>

                <div class="relative flex items-center gap-3 px-1">
                    <img src="{{ asset('logo/logoin.PNG') }}" alt="IN Institut Hijau Indonesia" class="w-10 h-10 shrink-0 object-contain rounded-xl bg-white p-1 shadow-sm">
                    <div class="min-w-0">
                        <div class="font-extrabold text-sm tracking-tight leading-tight">IN. PORTAL</div>
                        <div class="text-[11px] text-emerald-200/80 truncate">Smart Digital Gateway</div>
                    </div>
                </div>

                <div class="relative">
                    <a href="{{ route('portal.home', array_filter(['q' => $search])) }}"
                       class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ $selectedCategory === '' ? 'bg-white text-emerald-950 shadow-md' : 'text-emerald-100 hover:bg-white/10' }}">
                        <span class="flex items-center gap-2.5">
                            <x-portal-icon name="squares-2x2" class="w-4 h-4 shrink-0" />
                            <span>Semua Aplikasi</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedCategory === '' ? 'bg-emerald-100 text-emerald-900' : 'bg-white/10 text-emerald-200' }}">{{ $totalApps }}</span>
                    </a>
                </div>

                <div class="relative space-y-1.5">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Kategori Ekosistem</div>
                    <nav class="space-y-1">
                        @foreach($categories as $category)
                            <a href="{{ route('portal.home', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition {{ $selectedCategory === $category->slug ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10' }}">
                                <x-portal-icon :name="$category->icon ?? 'squares-2x2'" class="w-4 h-4 shrink-0 opacity-85" />
                                <span class="truncate">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="relative space-y-1.5 pt-3 border-t border-emerald-700/50">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Akses Cepat</div>
                    <a href="{{ route('sso.launch', 'program') }}" target="_blank"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-emerald-100/90 hover:bg-white/10 transition">
                        <x-portal-icon name="clipboard-document-check" class="w-4 h-4 shrink-0 opacity-85" />
                        <span>Portal Program IHI</span>
                    </a>
                    <a href="{{ route('sso.launch', 'care') }}" target="_blank"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-emerald-100/90 hover:bg-white/10 transition">
                        <x-portal-icon name="lifebuoy" class="w-4 h-4 shrink-0 opacity-85" />
                        <span>CARE Institute</span>
                    </a>
                    <a href="{{ route('sso.launch', 'whatsapp-layanan') }}" target="_blank"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-emerald-100/90 hover:bg-white/10 transition">
                        <x-portal-icon name="chat-bubble-left-right" class="w-4 h-4 shrink-0 opacity-85" />
                        <span>WhatsApp Layanan</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 space-y-5 sm:space-y-6">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Eco Canopy Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#053829] via-[#06523c] to-[#0d7466] text-white p-5 sm:p-7 shadow-lg">
                <!-- Topographic / Leaf Contour SVG Art -->
                <svg class="pointer-events-none absolute right-0 top-0 h-full w-64 sm:w-80 text-emerald-300/10" viewBox="0 0 300 220" fill="none">
                    <path d="M220 -20C150 20 120 90 155 150C190 210 270 230 320 190" stroke="currentColor" stroke-width="2"/>
                    <path d="M250 -10C190 35 165 95 195 145C225 195 290 205 330 175" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M180 20C215 65 215 125 180 175" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/>
                    <circle cx="240" cy="70" r="46" stroke="currentColor" stroke-width="1.2"/>
                </svg>

                <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div class="space-y-2 max-w-xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-[11px] font-semibold text-emerald-100">
                            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            {{ $isInternalMode ? 'Workspace Resmi Civitas @instituthijauindonesia.or.id' : 'Gerbang Ekosistem Digital Berkelanjutan' }}
                        </div>
                        <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                            @if($user)
                                Halo, {{ $user->name }}
                            @else
                                Ekosistem Digital Institut Hijau Indonesia
                            @endif
                        </h1>
                        <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                            Satu pintu akses menuju layanan pembelajaran hijau, program pemberdayaan, komunitas, dan dukungan terpadu.
                        </p>
                    </div>

                    <!-- Search + View Toggle -->
                    <div class="flex items-center gap-2 w-full lg:w-auto">
                        <form action="{{ route('portal.home') }}" method="GET" class="relative flex-1 lg:w-72">
                            @if($selectedCategory !== '')
                                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                            @endif
                            <svg class="w-4 h-4 text-emerald-200 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari layanan atau aplikasi..."
                                class="w-full rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white placeholder-emerald-100/75 focus:outline-none focus:bg-white/20 focus:ring-2 focus:ring-emerald-300/60">
                        </form>

                        <div class="hidden sm:inline-flex items-center rounded-2xl bg-white/15 border border-white/20 p-1 shrink-0">
                            <button type="button" id="btn-grid-view" onclick="setDirectoryView('grid')"
                                class="p-2 rounded-xl bg-white text-emerald-950 transition shadow-xs" title="Tampilan Grid">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                            </button>
                            <button type="button" id="btn-list-view" onclick="setDirectoryView('list')"
                                class="p-2 rounded-xl text-emerald-100 hover:text-white transition" title="Tampilan List">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Mobile Horizontal Category Pills (Touch-friendly on HP) -->
            <div class="lg:hidden -mx-4 px-4 overflow-x-auto no-scrollbar flex items-center gap-2">
                <a href="{{ route('portal.home', array_filter(['q' => $search])) }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold transition {{ $selectedCategory === '' ? 'bg-[#053b2c] text-white shadow-sm' : 'bg-white border border-emerald-900/10 text-slate-700' }}">
                    <x-portal-icon name="squares-2x2" class="w-3.5 h-3.5" />
                    <span>Semua ({{ $totalApps }})</span>
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('portal.home', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                       class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold transition {{ $selectedCategory === $category->slug ? 'bg-[#053b2c] text-white shadow-sm' : 'bg-white border border-emerald-900/10 text-slate-700' }}">
                        <x-portal-icon :name="$category->icon ?? 'squares-2x2'" class="w-3.5 h-3.5" />
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Announcements -->
            @if($announcements->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($announcements as $item)
                        <div class="rounded-2xl border px-4 py-3 flex items-start gap-3 {{ $item->type === 'warning' ? 'bg-amber-50/90 border-amber-200 text-amber-950' : 'bg-white/90 backdrop-blur-xs border-emerald-900/10 text-slate-800' }}">
                            <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $item->type === 'warning' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-emerald-900">{{ $item->title }}</span>
                                    <span class="text-[10px] text-slate-400 shrink-0">{{ $item->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $item->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Section Heading -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm sm:text-base font-extrabold text-emerald-950">Direktori Aplikasi</h2>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">{{ $totalApps }}</span>
                </div>
                @if($user && $user->isInternalAdmin())
                    <a href="{{ route('admin.index') }}" class="sm:hidden text-xs font-bold text-emerald-800 underline">Admin Portal</a>
                @endif
            </div>

            <!-- Eco-Bento Application Cards (Separated: Internal-Only vs Public/Shared) -->
            @php
                $internalOnlyApps = $applications->where('visibility', 'internal_only')->values();
                $publicSharedApps = $applications->where('visibility', '!=', 'internal_only')->values();
            @endphp

            @if($applications->isEmpty())
                <div class="rounded-3xl bg-white border border-emerald-900/10 p-10 text-center text-sm text-slate-500">
                    Tidak ada aplikasi yang sesuai dengan pencarian atau kategori yang dipilih.
                </div>
            @else
                <div class="space-y-8">
                    @if($isInternalMode && $internalOnlyApps->isNotEmpty())
                        <section class="space-y-3.5">
                            <div class="flex items-center justify-between border-b border-emerald-900/10 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-800"></span>
                                    <h3 class="text-sm sm:text-base font-extrabold text-emerald-950">Aplikasi Khusus Internal</h3>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-950 text-emerald-100 text-[10px] font-bold">{{ $internalOnlyApps->count() }}</span>
                                </div>
                                <span class="text-[11px] font-medium text-emerald-800">Khusus @instituthijauindonesia.or.id</span>
                            </div>
                            <div class="apps-directory-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                @foreach($internalOnlyApps as $app)
                                    @include('portal.partials.app-card', ['app' => $app])
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if($publicSharedApps->isNotEmpty())
                        <section class="space-y-3.5">
                            <div class="flex items-center justify-between border-b border-emerald-900/10 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                                        {{ $isInternalMode ? 'Aplikasi Publik & Terpadu' : 'Aplikasi & Layanan Publik' }}
                                    </h3>
                                    <span class="px-2 py-0.5 rounded-full bg-teal-100 text-teal-900 text-[10px] font-bold">{{ $publicSharedApps->count() }}</span>
                                </div>
                                <span class="text-[11px] font-medium text-slate-500">Akses Terbuka &amp; Terintegrasi</span>
                            </div>
                            <div class="apps-directory-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                @foreach($publicSharedApps as $app)
                                    @include('portal.partials.app-card', ['app' => $app])
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
            @endif
        </main>
    </div>

    <!-- Eco Footer -->
    <footer class="relative z-10 border-t border-emerald-900/10 bg-white/80 backdrop-blur-xs mt-auto">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-500">
            <img src="{{ asset('logo/logountukfooter.png') }}" alt="Institut Hijau Indonesia" class="h-7 w-auto object-contain">
            <div class="text-center sm:text-right">
                &copy; {{ date('Y') }} DTI Institut Hijau Indonesia &middot; <span class="font-mono text-emerald-800">in.instituthijauindonesia.or.id</span>
            </div>
        </div>
    </footer>
</div>

<script>
function setDirectoryView(mode) {
    const grids = document.querySelectorAll('.apps-directory-grid');
    const btnGrid = document.getElementById('btn-grid-view');
    const btnList = document.getElementById('btn-list-view');
    if (!grids.length || !btnGrid || !btnList) return;

    grids.forEach(grid => {
        if (mode === 'list') {
            grid.classList.remove('sm:grid-cols-2');
            grid.classList.add('grid-cols-1');
        } else {
            grid.classList.add('sm:grid-cols-2');
        }
    });

    if (mode === 'list') {
        btnList.classList.add('bg-white', 'text-emerald-950', 'shadow-xs');
        btnList.classList.remove('text-emerald-100');
        btnGrid.classList.remove('bg-white', 'text-emerald-950', 'shadow-xs');
        btnGrid.classList.add('text-emerald-100');
    } else {
        btnGrid.classList.add('bg-white', 'text-emerald-950', 'shadow-xs');
        btnGrid.classList.remove('text-emerald-100');
        btnList.classList.remove('bg-white', 'text-emerald-950', 'shadow-xs');
        btnList.classList.add('text-emerald-100');
    }
}
</script>

@if(!$user && config('services.google.client_id'))
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
window.addEventListener('load', function () {
    if (!window.google || !google.accounts || !google.accounts.id) return;

    google.accounts.id.initialize({
        client_id: @json(config('services.google.client_id')),
        callback: async function (response) {
            try {
                const res = await fetch(@json(route('auth.google.onetap')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ credential: response.credential }),
                });
                const data = await res.json();
                if (res.ok && data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Login Google gagal.');
                }
            } catch (e) {
                alert('Gagal terhubung ke server IN Portal.');
            }
        },
        hosted_domain: @json(config('services.in_portal.internal_domain', 'instituthijauindonesia.or.id')),
        auto_select: true,
        cancel_on_tap_outside: false
    });

    google.accounts.id.prompt();
});
</script>
@endif
@endsection
