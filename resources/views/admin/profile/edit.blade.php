@extends('admin.layout')

@section('title', 'Manage Profile & Bio')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Profile &amp; About Settings</h2>
        <p class="text-xs text-slate-400 mt-1">Update your headlines, bio, photos, contact details, and social channels dynamically.</p>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- 1. Hero Section Details -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
            <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider flex items-center gap-2">
                <span>🚀</span>
                <span>Hero &amp; Headline Details</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Badge Headline (e.g. FULL STACK DEVELOPER)</label>
                    <input type="text" name="badge_title" value="{{ old('badge_title', $profile->badge_title) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Hero Main Title</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $profile->hero_subtitle) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Hero Short Bio</label>
                <textarea name="hero_bio" rows="3" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">{{ old('hero_bio', $profile->hero_bio) }}</textarea>
            </div>
        </div>

        <!-- 2. About Me Section -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
            <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider flex items-center gap-2">
                <span>📖</span>
                <span>About Me Section</span>
            </h3>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">About Section Heading</label>
                <input type="text" name="about_heading" value="{{ old('about_heading', $profile->about_heading) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">About Bio / Academic &amp; Professional Background</label>
                <textarea name="about_text" rows="6" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors leading-relaxed">{{ old('about_text', $profile->about_text) }}</textarea>
            </div>
        </div>

        <!-- 3. Media & Profile Photos -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
            <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider flex items-center gap-2">
                <span>🖼️</span>
                <span>Profile Images &amp; CV Document</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Profile Picture</label>
                    <input type="file" name="profile_image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-2 text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                    @if($profile->profile_image)
                        <div class="mt-3 flex items-center gap-3">
                            <img src="{{ str_starts_with($profile->profile_image, 'images/') ? asset($profile->profile_image) : asset('storage/' . $profile->profile_image) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-700">
                            <span class="text-xs text-slate-400">Current profile picture</span>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Hero Background Image</label>
                    <input type="file" name="hero_bg_image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-2 text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                    @if($profile->hero_bg_image)
                        <div class="mt-3 flex items-center gap-3">
                            <img src="{{ str_starts_with($profile->hero_bg_image, 'images/') ? asset($profile->hero_bg_image) : asset('storage/' . $profile->hero_bg_image) }}" class="w-16 h-10 rounded-lg object-cover border border-slate-700">
                            <span class="text-xs text-slate-400">Current background image</span>
                        </div>
                    @endif
                </div>

                <div class="col-span-full">
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Custom CV PDF File (Optional - overrides auto-generated PDF)</label>
                    <input type="file" name="cv_file" accept=".pdf" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-2 text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                    @if($profile->cv_file)
                        <div class="mt-2 text-xs text-indigo-400">
                            Custom PDF is currently uploaded: <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank" class="underline">View PDF</a>
                        </div>
                    @else
                        <p class="mt-1.5 text-[11px] text-slate-500">Leaving this blank will automatically generate the PDF dynamically from your database data.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4. Contact & Social Links -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
            <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider flex items-center gap-2">
                <span>🌐</span>
                <span>Contact &amp; Social Links</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Location / Address</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">LinkedIn Profile URL</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Facebook Profile URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $profile->facebook_url) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">YouTube Channel URL</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $profile->youtube_url) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3.5 rounded-xl text-sm transition-all shadow-lg shadow-indigo-600/25">
                💾 Save Changes
            </button>
        </div>

    </form>
</div>
@endsection
