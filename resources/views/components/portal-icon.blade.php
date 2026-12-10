@props(['name' => 'squares-2x2', 'class' => 'w-6 h-6'])

@switch($name)
    @case('in-logo')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="40" height="40" rx="10" fill="white"/>
            <path d="M20 7C13.6 7 8.5 11.9 8.5 18.2C8.5 25.1 15.3 31.3 20 34C24.7 31.3 31.5 25.1 31.5 18.2C31.5 11.9 26.4 7 20 7Z" fill="#10B981" fill-opacity="0.16" stroke="#047857" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M20 12.5V27.5M20 19.5C20 16.5 23.5 14.5 25.5 14.5M20 22C20 19 16.5 17 14.5 17" stroke="#047857" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-elearning')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M24 9L6 17L24 25L42 17L24 9Z" fill="#F59E0B"/>
            <path d="M13 21.5V30.5C13 33.5 17.9 36 24 36C30.1 36 35 33.5 35 30.5V21.5L24 26.5L13 21.5Z" fill="#059669"/>
            <path d="M38 19V30" stroke="#047857" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="38" cy="31" r="2.2" fill="#F59E0B"/>
        </svg>
        @break

    @case('app-program')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="10" y="8" width="28" height="32" rx="5" fill="#0D9488" fill-opacity="0.14" stroke="#0D9488" stroke-width="2.4"/>
            <rect x="17" y="5" width="14" height="6" rx="2.5" fill="#0D9488"/>
            <path d="M16 21L21 26L32 15" stroke="#059669" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 32H32" stroke="#0D9488" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-forum')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 14C8 10.7 10.7 8 14 8H30C33.3 8 36 10.7 36 14V24C36 27.3 33.3 30 30 30H18L10 36V30C8.9 29 8 27.6 8 26V14Z" fill="#16A34A" fill-opacity="0.16" stroke="#16A34A" stroke-width="2.4" stroke-linejoin="round"/>
            <path d="M22 20H34C37.3 20 40 22.7 40 26V34C40 35.6 39.1 37 38 38V42L31 38H22C18.7 38 16 35.3 16 32V26C16 22.7 18.7 20 22 20Z" fill="#22C55E" fill-opacity="0.22" stroke="#15803D" stroke-width="2.2" stroke-linejoin="round"/>
            <circle cx="24" cy="29" r="1.6" fill="#15803D"/>
            <circle cx="29" cy="29" r="1.6" fill="#15803D"/>
            <circle cx="34" cy="29" r="1.6" fill="#15803D"/>
        </svg>
        @break

    @case('app-alumni')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="24" cy="15" r="5.5" fill="#0284C7" fill-opacity="0.2" stroke="#0284C7" stroke-width="2.4"/>
            <circle cx="12.5" cy="19.5" r="4" fill="#38BDF8" fill-opacity="0.25" stroke="#0369A1" stroke-width="2"/>
            <circle cx="35.5" cy="19.5" r="4" fill="#38BDF8" fill-opacity="0.25" stroke="#0369A1" stroke-width="2"/>
            <path d="M14 36C14 30.5 18.5 26 24 26C29.5 26 34 30.5 34 36" stroke="#0284C7" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M6 36C6 32 9 29 12.5 29" stroke="#0369A1" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M42 36C42 32 39 29 35.5 29" stroke="#0369A1" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-care')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="24" cy="24" r="16" fill="#F59E0B" fill-opacity="0.16" stroke="#D97706" stroke-width="2.4"/>
            <circle cx="24" cy="24" r="7" fill="white" stroke="#D97706" stroke-width="2.4"/>
            <path d="M12.7 12.7L19 19M29 29L35.3 35.3M35.3 12.7L29 19M19 29L12.7 35.3" stroke="#D97706" stroke-width="2.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-kmo')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 14C7 11.2 9.2 9 12 9H19L23 13H36C38.8 13 41 15.2 41 18V34C41 36.8 38.8 39 36 39H12C9.2 39 7 36.8 7 34V14Z" fill="#0F766E" fill-opacity="0.18" stroke="#0F766E" stroke-width="2.4" stroke-linejoin="round"/>
            <path d="M15 24H33M15 30H26" stroke="#0F766E" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-meet')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="13" width="24" height="22" rx="4" fill="#4F46E5" fill-opacity="0.16" stroke="#4F46E5" stroke-width="2.4"/>
            <path d="M30 20L41 14V34L30 28V20Z" fill="#6366F1" fill-opacity="0.25" stroke="#4F46E5" stroke-width="2.4" stroke-linejoin="round"/>
        </svg>
        @break

    @case('app-shortlin')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 29L29 19" stroke="#7C3AED" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M21 15L24 12C27.3 8.7 32.7 8.7 36 12C39.3 15.3 39.3 20.7 36 24L33 27" stroke="#7C3AED" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M27 33L24 36C20.7 39.3 15.3 39.3 12 36C8.7 32.7 8.7 27.3 12 24L15 21" stroke="#8B5CF6" stroke-width="2.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-dti')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="10" width="32" height="22" rx="4" fill="#334155" fill-opacity="0.14" stroke="#334155" stroke-width="2.4"/>
            <path d="M18 38H30M24 32V38" stroke="#334155" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M17 19L21 23L17 27M24 27H31" stroke="#059669" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('app-website-ihi')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="24" cy="24" r="16" fill="#15803D" fill-opacity="0.14" stroke="#15803D" stroke-width="2.4"/>
            <ellipse cx="24" cy="24" rx="7" ry="16" stroke="#15803D" stroke-width="2.2"/>
            <path d="M8.5 24H39.5M11 16H37M11 32H37" stroke="#15803D" stroke-width="2"/>
        </svg>
        @break

    @case('app-profil-ihi')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="7" y="11" width="34" height="26" rx="4" fill="#047857" fill-opacity="0.14" stroke="#047857" stroke-width="2.4"/>
            <circle cx="17" cy="22" r="3.5" fill="#047857"/>
            <path d="M12 31C12 28.2 14.2 26.5 17 26.5C19.8 26.5 22 28.2 22 31" stroke="#047857" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M27 20H35M27 26H35M27 31H32" stroke="#059669" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        @break

    @case('app-whatsapp-layanan')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="24" cy="24" r="18" fill="#22C55E"/>
            <path d="M24 12C17.4 12 12 17.4 12 24C12 26.1 12.6 28.2 13.6 30L12 36L18.2 34.4C20 35.4 22 35.9 24 35.9C30.6 35.9 36 30.5 36 24C36 17.4 30.6 12 24 12ZM30.8 28.7C30.5 29.5 29.1 30.2 28.5 30.3C27.9 30.4 27.1 30.4 26.3 30.2C25.8 30 25.1 29.8 24.3 29.4C20.8 27.9 18.5 24.3 18.3 24.1C18.1 23.9 16.9 22.2 16.9 20.5C16.9 18.8 17.8 17.9 18.1 17.6C18.4 17.2 18.8 17.1 19 17.1H19.7C19.9 17.1 20.2 17 20.5 17.7C20.8 18.4 21.5 20.1 21.6 20.3C21.7 20.5 21.7 20.7 21.6 20.9C21.5 21.1 21.4 21.3 21.2 21.5C21 21.7 20.9 21.9 20.7 22.1C20.5 22.3 20.3 22.5 20.5 22.8C20.7 23.2 21.4 24.3 22.4 25.2C23.7 26.4 24.8 26.7 25.2 26.9C25.5 27.1 25.8 27 26 26.8C26.2 26.6 26.9 25.8 27.1 25.4C27.3 25.1 27.6 25.1 27.9 25.2C28.2 25.3 29.9 26.2 30.3 26.3C30.6 26.5 30.9 26.6 31 26.8C31.1 27 31.1 27.9 30.8 28.7Z" fill="white"/>
        </svg>
        @break

    @case('academic-cap')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
        @break

    @case('building-office')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" /></svg>
        @break

    @case('clipboard-document-check')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75H6A2.25 2.25 0 0 1 3.75 16.5V8.25" /></svg>
        @break

    @case('user-group')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
        @break

    @case('globe-alt')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" /></svg>
        @break

    @case('shield-check')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
        @break

    @case('book-open')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
        @break

    @case('chat-bubble-left-right')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
        @break

    @case('cpu-chip')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
        @break

    @case('chart-bar')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
        @break

    @default
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
@endswitch
