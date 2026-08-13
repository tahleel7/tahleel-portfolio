<!DOCTYPE html>
<html lang="en" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>
<body class="portfolio-body">

    <header class="portfolio-header">
        <nav class="nav-container">

            <a href="#" class="nav-logo-link" aria-label="Homepage">
                <img src="{{ asset('images/logo.png') }}" class="nav-logo-img" alt="Tahleel Nazar Logo">
            </a>

            <!-- Desktop Navigation Menu -->
            <ul class="hidden md:flex items-center gap-4 md:gap-6 text-xs md:text-sm font-semibold text-slate-400">
                <li class="nav-item"><a href="#hero">Home</a></li>
                <li class="nav-item"><a href="#about">About</a></li>
                <li class="nav-item"><a href="#tech-stack">Skills</a></li>
                <li class="nav-item"><a href="#projects">Projects</a></li>
                <li class="nav-item"><a href="#experience">Experience</a></li>
                <li class="nav-item">
                    <a href="{{ route('portfolio.download-cv') }}" class="btn-cv-download flex items-center gap-1.5 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-3 py-1.5 rounded-lg hover:bg-indigo-600 hover:text-white transition-all duration-300">
                        <span>Download CV</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                        </svg>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="btn-contact">Contact</a>
                </li>
            </ul>

            <!-- Hamburger Button (Mobile only) -->
            <button id="menu-toggle" class="flex md:hidden flex-col justify-center items-center w-8 h-8 space-y-1.5 focus:outline-none z-50 cursor-pointer" aria-label="Toggle Navigation">
                <span class="w-6 h-0.5 bg-slate-300 transition-all duration-300 line-1"></span>
                <span class="w-6 h-0.5 bg-slate-300 transition-all duration-300 line-2"></span>
                <span class="w-6 h-0.5 bg-slate-300 transition-all duration-300 line-3"></span>
            </button>

            <!-- Mobile Navigation Overlay -->
            <div id="mobile-menu" class="fixed inset-0 top-0 left-0 w-full h-screen bg-slate-950/96 backdrop-blur-2xl flex flex-col justify-center items-center translate-x-full transition-transform duration-500 ease-in-out z-45 md:hidden">
                <ul class="flex flex-col items-center gap-8 text-2xl font-bold text-slate-300 w-full px-12">
                    <li><a href="#hero" class="mobile-link hover:text-indigo-400 transition-colors duration-300">Home</a></li>
                    <li><a href="#about" class="mobile-link hover:text-indigo-400 transition-colors duration-300">About</a></li>
                    <li><a href="#tech-stack" class="mobile-link hover:text-indigo-400 transition-colors duration-300">Skills</a></li>
                    <li><a href="#projects" class="mobile-link hover:text-indigo-400 transition-colors duration-300">Projects</a></li>
                    <li><a href="#experience" class="mobile-link hover:text-indigo-400 transition-colors duration-300">Experience</a></li>
                    <li class="w-full mt-6 flex flex-col gap-4 items-center">
                        <a href="{{ route('portfolio.download-cv') }}" class="mobile-link flex items-center justify-center gap-2.5 w-full max-w-[260px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/30 py-3.5 rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-300 shadow-lg shadow-indigo-500/5">
                            <span class="text-sm font-semibold">Download CV</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                            </svg>
                        </a>
                        <a href="#contact" class="mobile-link flex items-center justify-center w-full max-w-[260px] bg-indigo-600 text-white py-3.5 rounded-xl hover:bg-indigo-500 transition-all duration-300 shadow-lg shadow-indigo-600/20 text-sm font-semibold">Contact</a>
                    </li>
                </ul>
            </div>

        </nav>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="portfolio-footer">
        <p>Tahleel Nazar Tagelsir Abbas, &copy; {{ date('Y') }}. All rights reserved.</p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true, offset: 100, easing: 'ease-out-cubic' });

        // Mobile Menu Logic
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