@extends('admin.layout')

@section('title', 'Manage Profile & Bio')

@section('content')
<div class="w-full">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-5 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Identity &amp; Content</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">Profile, Hero &amp; About Settings</h2>
            <p class="text-xs text-slate-500 mt-1">Everything you edit here updates the Hero, About, Contact, and auto-generated CV PDF.</p>
        </div>
        <a href="{{ route('portfolio.home') }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-700 bg-white border border-sky-200 hover:bg-sky-50 px-4 py-2 rounded-xl transition-colors shadow-2xs">
            <span>Preview Live Page</span>
            <span>&nearr;</span>
        </a>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Hero Section Details -->
        <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-sm font-bold">01</span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Hero &amp; Headline Details</h3>
                    <p class="text-[11px] text-slate-500">Top banner name, badge, title, and professional summary.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name ?: 'Tahleel Nazar Tagelsir Abbas') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Badge Headline *</label>
                    <input type="text" name="badge_title" value="{{ old('badge_title', $profile->badge_title ?: 'FULL STACK SOFTWARE ENGINEER') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Hero Main Title *</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $profile->hero_title ?: 'TAHLEEL NAZAR') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Hero Subtitle *</label>
                    <input type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $profile->hero_subtitle ?: 'Full Stack Software Engineer · Data Science & AI · University Teaching Assistant') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Hero Short Bio</label>
                <textarea name="hero_bio" rows="3" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl p-4 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all leading-relaxed">{{ old('hero_bio', $profile->hero_bio) }}</textarea>
            </div>
        </div>

        <!-- 2. About Me Section -->
        <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-sm font-bold">02</span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">About &amp; Academic Background</h3>
                    <p class="text-[11px] text-slate-500">Heading and detailed narrative shown in the About section.</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">About Section Heading *</label>
                <input type="text" name="about_heading" value="{{ old('about_heading', $profile->about_heading ?: 'Academic Excellence & Engineering Craft') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">About Bio / Professional Narrative</label>
                <textarea name="about_text" rows="6" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl p-4 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all leading-relaxed">{{ old('about_text', $profile->about_text) }}</textarea>
            </div>
        </div>

        <!-- 3. Media & Profile Photos -->
        <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-sm font-bold">03</span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Profile Photos &amp; CV PDF</h3>
                    <p class="text-[11px] text-slate-500">Upload a new Hero portrait, background, or custom PDF CV.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Hero Portrait Image</label>
                    <input type="file" name="profile_image" accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                    <div class="mt-3 flex items-center gap-3">
                        <img src="{{ $profile->profile_image ? (str_starts_with($profile->profile_image, 'images/') ? asset($profile->profile_image) : asset('storage/' . $profile->profile_image)) : asset('images/portrait-hero.jpg') }}" class="w-14 h-14 rounded-xl object-cover object-center border border-sky-200 bg-white">
                        <span class="text-xs text-slate-500">Current Hero portrait</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Secondary / Background Image</label>
                    <input type="file" name="hero_bg_image" accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                    @if($profile->hero_bg_image)
                        <div class="mt-3 flex items-center gap-3">
                            <img src="{{ str_starts_with($profile->hero_bg_image, 'images/') ? asset($profile->hero_bg_image) : asset('storage/' . $profile->hero_bg_image) }}" class="w-20 h-12 rounded-xl object-cover border border-sky-200 bg-white">
                            <span class="text-xs text-slate-500">Current secondary image</span>
                        </div>
                    @endif
                </div>

                <div class="col-span-full p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Browser Favicon Icon (ICO, PNG, SVG, WEBP)</label>
                    <input type="file" name="favicon" accept=".ico,.png,.jpg,.jpeg,.svg,.webp,image/*" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                    @php
                        $favPath = $siteFavicon ?? 'favicon.ico';
                        $favUrl = str_starts_with($favPath, 'settings/') ? asset('storage/' . $favPath) : asset($favPath);
                    @endphp
                    <div class="mt-3 flex items-center gap-3">
                        <img src="{{ $favUrl }}" class="w-9 h-9 rounded-lg object-contain border border-sky-200 bg-white p-1" alt="Current Favicon">
                        <span class="text-xs text-slate-500">Current browser tab icon (applies to both live site and admin dashboard).</span>
                    </div>
                </div>

                <div class="col-span-full p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Custom CV PDF File (Optional &mdash; overrides auto-generated PDF)</label>
                    <input type="file" name="cv_file" accept=".pdf" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                    @if($profile->cv_file)
                        <div class="mt-2 text-xs text-sky-700 font-medium">
                            Custom PDF active: <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank" class="underline font-bold">View Uploaded PDF &nearr;</a>
                        </div>
                    @else
                        <p class="mt-2 text-[11px] text-slate-500">Leaving this blank automatically generates a Sky-themed PDF CV from your portfolio data.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4. Contact & Social Links -->
        <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-sm font-bold">04</span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Contact &amp; Social Channels</h3>
                    <p class="text-[11px] text-slate-500">Displayed in Hero, Contact section, and CV PDF.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email ?: 'tahleelnazar168@gmail.com') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Phone Numbers</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone ?: '0110923027 - 0900935296') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Location / Address</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location ?: 'Mamora, Khartoum, Sudan') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">LinkedIn Profile URL</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url ?: 'https://www.linkedin.com/in/tahleel-nazar-882972247') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Facebook Profile URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $profile->facebook_url ?: 'https://www.facebook.com/share/1Ck3ByTs1k/') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">YouTube Channel URL</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $profile->youtube_url ?: 'https://www.youtube.com/@tahleel1003') }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition-all">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl text-sm transition-all shadow-md shadow-sky-600/20 cursor-pointer">
                Save Profile Changes
            </button>
        </div>

    </form>
</div>
@endsection
