<!DOCTYPE html>
<html lang="en" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_title'] ?? (($profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas') . ' — Full Stack Software Engineer') }}</title>
    @php
        $favPath = $settings['site_favicon'] ?? 'favicon.ico';
        $favUrl = str_starts_with($favPath, 'settings/') ? asset('storage/' . $favPath) : asset($favPath);
    @endphp
    <link rel="icon" href="{{ $favUrl }}?v={{ md5($favPath) }}">
    <link rel="shortcut icon" href="{{ $favUrl }}?v={{ md5($favPath) }}">
    <meta name="description" content="Portfolio of Tahleel Nazar Tagelsir Abbas, Full Stack Software Engineer specializing in Laravel, Flutter, Desktop Apps, Data Science, and Deep Learning.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="portfolio-body">

    <header class="portfolio-header">
        <nav class="nav-container">

            <a href="#hero" class="nav-logo-link" aria-label="Homepage">
                <img src="{{ asset('images/logo.png') }}" class="nav-logo-img" alt="Tahleel Nazar Logo">
                <span class="hidden sm:inline-block text-sm font-extrabold tracking-tight text-slate-900">
                    {{ $settings['nav_brand'] ?? 'Tahleel' }}<span class="text-sky-600">{{ $settings['nav_brand_accent'] ?? '.dev' }}</span>
                </span>
            </a>

            <!-- Desktop Navigation Menu -->
            <ul class="hidden lg:flex items-center gap-6 text-sm font-semibold">
                <li class="nav-item"><a href="#hero">{{ $settings['nav_home'] ?? 'Home' }}</a></li>
                <li class="nav-item"><a href="#about">{{ $settings['nav_about'] ?? 'About & Education' }}</a></li>
                <li class="nav-item"><a href="#tech-stack">{{ $settings['nav_skills'] ?? 'Skills' }}</a></li>
                <li class="nav-item"><a href="#experience">{{ $settings['nav_experience'] ?? 'Experience' }}</a></li>
                <li class="nav-item"><a href="#projects">{{ $settings['nav_projects'] ?? 'Projects' }}</a></li>
                <li class="nav-item"><a href="#credentials">{{ $settings['nav_credentials'] ?? 'Credentials' }}</a></li>
                <li>
                    <a href="{{ route('portfolio.download-cv') }}" class="flex items-center gap-1.5 bg-sky-50 text-sky-700 border border-sky-200 px-3.5 py-2 rounded-xl hover:bg-sky-100 hover:border-sky-300 transition-all duration-300 font-semibold">
                        <span>{{ $settings['nav_download_cv'] ?? 'Download CV' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                        </svg>
                    </a>
                </li>
                <li>
                    <a href="#contact" class="btn-contact">{{ $settings['nav_contact'] ?? 'Contact Me' }}</a>
                </li>
            </ul>

            <!-- Hamburger Button (Mobile / Tablet) -->
            <button id="menu-toggle" class="flex lg:hidden flex-col justify-center items-center w-9 h-9 space-y-1.5 focus:outline-none z-50 cursor-pointer rounded-lg hover:bg-sky-50 transition-colors" aria-label="Toggle Navigation">
                <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 line-1"></span>
                <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 line-2"></span>
                <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 line-3"></span>
            </button>

            <!-- Mobile Navigation Overlay -->
            <div id="mobile-menu" class="fixed inset-0 top-0 left-0 w-full h-screen bg-white/98 backdrop-blur-xl flex flex-col justify-center items-center translate-x-full transition-transform duration-300 ease-in-out z-40 lg:hidden">
                <ul class="flex flex-col items-center gap-6 text-xl font-bold text-slate-800 w-full px-8">
                    <li><a href="#hero" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_home'] ?? 'Home' }}</a></li>
                    <li><a href="#about" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_about'] ?? 'About & Education' }}</a></li>
                    <li><a href="#tech-stack" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_skills'] ?? 'Skills' }}</a></li>
                    <li><a href="#experience" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_experience'] ?? 'Experience' }}</a></li>
                    <li><a href="#projects" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_projects'] ?? 'Projects' }}</a></li>
                    <li><a href="#credentials" class="mobile-link hover:text-sky-600 transition-colors">{{ $settings['nav_credentials'] ?? 'Credentials' }}</a></li>
                    <li class="w-full mt-4 flex flex-col gap-3 items-center">
                        <a href="{{ route('portfolio.download-cv') }}" class="mobile-link flex items-center justify-center gap-2 w-full max-w-[260px] bg-sky-50 text-sky-700 border border-sky-200 py-3 rounded-xl hover:bg-sky-100 transition-all text-sm font-semibold">
                            <span>{{ $settings['nav_download_cv'] ?? 'Download CV' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                            </svg>
                        </a>
                        <a href="#contact" class="mobile-link flex items-center justify-center w-full max-w-[260px] bg-sky-600 text-white py-3 rounded-xl hover:bg-sky-700 transition-all shadow-md shadow-sky-600/20 text-sm font-semibold">{{ $settings['nav_contact'] ?? 'Contact Me' }}</a>
                    </li>
                </ul>
            </div>

        </nav>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="portfolio-footer">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="font-medium text-slate-600">
                {{ $settings['footer_left'] ?? ('Tahleel Nazar Tagelsir Abbas © ' . date('Y') . '. All rights reserved.') }}
            </p>
            <p class="text-slate-400">
                {{ $settings['footer_right'] ?? 'Full Stack Software Engineer · Khartoum, Sudan' }}
            </p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, offset: 60, easing: 'ease-out-cubic' });

        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        function toggleMenu() {
            menuToggle.classList.toggle('open');
            mobileMenu.classList.toggle('translate-x-full');
            mobileMenu.classList.toggle('translate-x-0');
            document.body.classList.toggle('overflow-hidden');
        }

        menuToggle.addEventListener('click', toggleMenu);

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (link.getAttribute('href').startsWith('#')) {
                    menuToggle.classList.remove('open');
                    mobileMenu.classList.add('translate-x-full');
                    mobileMenu.classList.remove('translate-x-0');
                    document.body.classList.remove('overflow-hidden');
                }
            });
        });
    </script>
</body>
</html>
