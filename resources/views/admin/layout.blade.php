<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — Tahleel.dev CMS</title>
    @php
        $adminFavPath = \App\Models\SiteSetting::where('key', 'site_favicon')->value('value') ?: 'favicon.ico';
        $adminFavUrl = str_starts_with($adminFavPath, 'settings/') ? asset('storage/' . $adminFavPath) : asset($adminFavPath);
    @endphp
    <link rel="icon" href="{{ $adminFavUrl }}?v={{ md5($adminFavPath) }}">
    <link rel="shortcut icon" href="{{ $adminFavUrl }}?v={{ md5($adminFavPath) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-sky-50/40 text-slate-800 min-h-screen flex flex-col antialiased overflow-x-hidden selection:bg-sky-500/15 selection:text-sky-700" style="font-family: 'Inter', sans-serif;">

    <!-- Admin Header -->
    <header class="border-b border-sky-100 bg-white/95 backdrop-blur-md sticky top-0 z-40 shadow-2xs">
        <div class="w-full max-w-[1600px] mx-auto px-3 sm:px-5 lg:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 sm:h-9 w-auto object-contain shrink-0" alt="Tahleel Nazar Logo">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-slate-900 text-sm sm:text-base tracking-tight truncate">Tahleel<span class="text-sky-600">.dev</span></span>
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200 px-2 py-0.5 rounded-full shrink-0">CMS</span>
                        </div>
                        <p class="text-[11px] text-slate-500 hidden sm:block">Portfolio Content Management</p>
                    </div>
                </a>

                <!-- Desktop Navigation Tabs -->
                <nav class="hidden md:flex items-center gap-1.5">
                    <a href="{{ route('admin.profile.edit') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700' }}">
                        Profile &amp; Bio
                    </a>
                    <a href="{{ route('admin.content.edit') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.content.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700' }}">
                        Sections &amp; Content
                    </a>
                    <a href="{{ route('admin.skills.index') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.skills.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700' }}">
                        Skills
                    </a>
                    <a href="{{ route('admin.projects.index') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700' }}">
                        Projects &amp; Gallery
                    </a>
                    <a href="{{ route('admin.experiences.index') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.experiences.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700' }}">
                        Experience
                    </a>
                    <a href="{{ route('portfolio.home') }}" target="_blank" class="ml-1 shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 transition-all inline-flex items-center gap-1.5">
                        <span>Live Site</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline shrink-0">
                        @csrf
                        <button type="submit" class="whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 transition-all cursor-pointer">
                            Logout
                        </button>
                    </form>
                </nav>

                <!-- Mobile Actions (Live + Hamburger Menu) -->
                <div class="flex items-center gap-2 md:hidden shrink-0">
                    <a href="{{ route('portfolio.home') }}" target="_blank" class="px-3 py-2 rounded-xl text-xs font-semibold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 transition-all inline-flex items-center gap-1">
                        <span>Live</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                    <button type="button" id="admin-menu-toggle" class="w-9 h-9 rounded-xl border border-sky-200 bg-white hover:bg-sky-50 text-slate-700 flex items-center justify-center transition-colors cursor-pointer" aria-label="Toggle admin menu" aria-expanded="false">
                        <svg id="admin-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        <svg id="admin-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Menu (Clean vertical stack, zero clipping or scrollbar) -->
            <nav id="admin-mobile-nav" class="hidden md:hidden mt-3 pt-3 border-t border-sky-100 grid grid-cols-1 gap-1.5">
                <a href="{{ route('admin.profile.edit') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'bg-sky-50/40 text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                    Profile &amp; Bio
                </a>
                <a href="{{ route('admin.content.edit') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.content.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'bg-sky-50/40 text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                    Sections &amp; Content
                </a>
                <a href="{{ route('admin.skills.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.skills.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'bg-sky-50/40 text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                    Skills
                </a>
                <a href="{{ route('admin.projects.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'bg-sky-50/40 text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                    Projects &amp; Gallery
                </a>
                <a href="{{ route('admin.experiences.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.experiences.*') ? 'bg-sky-600 text-white shadow-sm shadow-sky-600/20' : 'bg-sky-50/40 text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                    Experience
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-1 pt-2 border-t border-sky-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 transition-all cursor-pointer">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <script>
        (function () {
            const btn = document.getElementById('admin-menu-toggle');
            const nav = document.getElementById('admin-mobile-nav');
            const openIcon = document.getElementById('admin-icon-open');
            const closeIcon = document.getElementById('admin-icon-close');
            if (!btn || !nav) return;

            btn.addEventListener('click', function () {
                const isHidden = nav.classList.toggle('hidden');
                openIcon.classList.toggle('hidden', !isHidden);
                closeIcon.classList.toggle('hidden', isHidden);
                btn.setAttribute('aria-expanded', String(!isHidden));
            });
        })();
    </script>

    <!-- Main Content (Minimal side margins, responsive across all screens) -->
    <main class="flex-grow w-full max-w-[1600px] mx-auto px-3 sm:px-5 lg:px-6 py-5 sm:py-7">

        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-5 p-3.5 sm:p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-medium flex items-center gap-2.5 shadow-2xs">
                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3.5 sm:p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1.5 shadow-2xs">
                <p class="font-bold">Please fix the following errors:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-sky-100 py-5 text-center text-xs text-slate-500 px-4">
        Tahleel Nazar Tagelsir Abbas &bull; Sky CMS Dashboard
    </footer>

</body>
</html>
