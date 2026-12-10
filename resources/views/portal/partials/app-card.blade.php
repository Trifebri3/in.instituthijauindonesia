@php
    $iconKey = in_array($app->slug, $knownAppLogos, true)
        ? 'app-' . $app->slug
        : ($app->icon ?? 'squares-2x2');
    $isInternalOnlyApp = $app->visibility === 'internal_only';
@endphp

<div class="group relative overflow-hidden rounded-3xl bg-white border {{ $isInternalOnlyApp ? 'border-emerald-900/20' : 'border-emerald-900/10' }} p-5 flex flex-col justify-between shadow-xs hover:shadow-lg hover:-translate-y-0.5 hover:border-emerald-400/70 transition duration-200">
    <!-- Organic Leaf-Curve Corner Accent -->
    <div class="pointer-events-none absolute -top-2 -right-2 w-24 h-24 rounded-bl-[3rem] {{ $isInternalOnlyApp ? 'bg-gradient-to-br from-emerald-200/70 to-teal-100/50' : 'bg-gradient-to-br from-emerald-100/70 to-teal-50/40' }} transition group-hover:scale-110"></div>

    <div class="relative flex items-start gap-4">
        <!-- Branded App Logo Frame -->
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl {{ $app->slug === 'forum' ? 'bg-[#064332] ring-1 ring-emerald-900/20' : 'bg-white ring-1 ring-emerald-900/10' }} flex items-center justify-center shrink-0 shadow-xs p-2">
            @if(isset($appImageLogos[$app->slug]))
                <img src="{{ asset($appImageLogos[$app->slug]) }}" alt="{{ $app->name }}" class="w-full h-full object-contain">
            @else
                <x-portal-icon :name="$iconKey" class="w-10 h-10 sm:w-11 sm:h-11" />
            @endif
        </div>

        <div class="min-w-0 flex-1">
            <h3 class="font-extrabold text-sm sm:text-base text-slate-900 leading-snug group-hover:text-emerald-900 transition">
                {{ $app->name }}
            </h3>
            <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                @if($isInternalOnlyApp)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-950 text-emerald-100 text-[10px] font-bold">Internal Only</span>
                @else
                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-semibold">Umum</span>
                @endif
                @if($app->category)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-semibold border border-emerald-200/70">
                        {{ $app->category->name }}
                    </span>
                @endif
                @if($app->sso_enabled)
                    <span class="px-2 py-0.5 rounded-full bg-teal-50 text-teal-800 text-[10px] font-bold border border-teal-200/70">SSO</span>
                @endif
            </div>
            @if($app->tagline)
                <p class="text-xs text-slate-500 mt-2 leading-relaxed line-clamp-2">{{ $app->tagline }}</p>
            @endif
        </div>
    </div>

    <div class="relative mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
        <span class="hidden sm:inline text-[11px] font-mono text-slate-400 truncate">{{ parse_url($app->url, PHP_URL_HOST) }}</span>
        <a href="{{ route('sso.launch', $app->slug) }}" target="{{ $app->open_in_new_tab ? '_blank' : '_self' }}"
           class="w-full sm:w-auto sm:flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#053b2c] hover:bg-emerald-800 text-white text-xs font-bold transition shadow-xs">
            <span>{{ ($app->sso_enabled && $user) ? 'Masuk via SSO' : 'Buka aplikasi' }}</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>
</div>
