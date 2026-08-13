<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Tahleel Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col antialiased">

    <!-- Admin Header -->
    <header class="border-b border-slate-800 bg-slate-900/60 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-600/30">TP</span>
                <div>
                    <h1 class="font-bold text-white text-base leading-none">Tahleel Portfolio CMS</h1>
                    <p class="text-[11px] text-slate-400 mt-0.5">Admin Management System</p>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                <a href="{{ route('admin.profile.edit') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    👤 Profile &amp; Bio
                </a>
                <a href="{{ route('admin.skills.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.skills.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    ⚡ Skills
                </a>
                <a href="{{ route('admin.projects.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    🚀 Projects
                </a>
                <a href="{{ route('admin.experiences.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.experiences.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    💼 Experience
                </a>
                <a href="{{ route('portfolio.home') }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800/80 hover:bg-slate-700 text-indigo-400 border border-indigo-500/20 transition-all flex items-center gap-1">
                    <span>Live Site</span>
                    <span>↗</span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 py-8">
        
        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-950/40 border border-emerald-500/30 text-emerald-300 rounded-xl text-xs flex items-center gap-2">
                <span>✨</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-rose-950/40 border border-rose-500/30 text-rose-300 rounded-xl text-xs space-y-1">
                <p class="font-bold">⚠️ Please fix the following errors:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 py-6 text-center text-xs text-slate-600">
        Tahleel Nazar Portfolio &bull; CMS Dashboard
    </footer>

</body>
</html>
