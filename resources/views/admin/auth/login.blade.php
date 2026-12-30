<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In — Tahleel.dev CMS</title>
    @php
        $loginFavPath = \App\Models\SiteSetting::where('key', 'site_favicon')->value('value') ?: 'favicon.ico';
        $loginFavUrl = str_starts_with($loginFavPath, 'settings/') ? asset('storage/' . $loginFavPath) : asset($loginFavPath);
    @endphp
    <link rel="icon" href="{{ $loginFavUrl }}?v={{ md5($loginFavPath) }}">
    <link rel="shortcut icon" href="{{ $loginFavUrl }}?v={{ md5($loginFavPath) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-white bg-sky-grid min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased text-slate-800" style="font-family: 'Inter', sans-serif;">

    <!-- Soft ambient sky glows -->
    <div class="pointer-events-none fixed -top-24 -right-24 w-96 h-96 rounded-full bg-sky-100/70 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -left-24 w-80 h-80 rounded-full bg-sky-50/90 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <a href="{{ route('portfolio.home') }}" class="inline-flex items-center gap-2.5 mb-3">
                <img src="{{ asset('images/logo.png') }}" class="h-11 w-auto object-contain" alt="Tahleel Nazar Logo">
                <div class="text-left">
                    <div class="flex items-center gap-2">
                        <span class="font-black text-slate-900 text-lg tracking-tight">Tahleel<span class="text-sky-600">.dev</span></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200 px-2 py-0.5 rounded-full">CMS</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Admin Portal Authentication</p>
                </div>
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white border-2 border-sky-200/90 rounded-3xl p-6 sm:p-8 shadow-xl shadow-sky-900/8">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-sky-100">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900">Sign in to Dashboard</h1>
                    <p class="text-xs text-slate-500">Enter your admin password to continue.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-medium flex items-center gap-2">
                    <span class="font-bold">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-3 bg-sky-50 border border-sky-200 text-sky-800 rounded-xl text-xs font-medium">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium space-y-1">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Admin Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autofocus
                            autocomplete="current-password"
                            placeholder="Enter admin password"
                            class="w-full bg-slate-50/80 border border-slate-200 rounded-xl pl-4 pr-11 py-3 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-sky-600 transition-colors cursor-pointer"
                            aria-label="Toggle password visibility"
                        >
                            <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 rounded-xl text-sm shadow-md shadow-sky-600/20 transition-all cursor-pointer"
                >
                    Sign In
                </button>
            </form>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('portfolio.home') }}" class="text-xs font-semibold text-slate-500 hover:text-sky-600 transition-colors">
                &larr; Back to Portfolio Website
            </a>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            if (!btn || !input) return;

            btn.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeClosed.classList.toggle('hidden', !isPassword);
            });
        })();
    </script>
</body>
</html>
