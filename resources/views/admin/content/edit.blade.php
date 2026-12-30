@extends('admin.layout')

@section('title', 'Sections & Content Editor')

@section('content')
<div class="w-full">

    <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Top Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-sky-100">
            <div>
                <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Full Page CMS</span>
                <h2 class="text-2xl font-black text-slate-900 mt-0.5">Sections, Headings &amp; Content</h2>
                <p class="text-xs text-slate-500 mt-1">Edit every section name, button, stat card, badge, certificate, organization, language, navigation link, and footer line on the live site.</p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('portfolio.home') }}" target="_blank" class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-white border border-sky-200 text-sky-700 hover:bg-sky-50 transition-colors">
                    Live Site &nearr;
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white shadow-sm shadow-sky-600/20 transition-all cursor-pointer">
                    Save All Changes
                </button>
            </div>
        </div>

        <!-- Section Navigation Tabs -->
        <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto bg-white border border-sky-100 rounded-2xl p-2 shadow-2xs" id="cms-tabs">
            <button type="button" data-tab="tab-nav" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold bg-sky-600 text-white transition-all cursor-pointer">Navigation &amp; Footer</button>
            <button type="button" data-tab="tab-hero" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition-all cursor-pointer">Hero &amp; Stats</button>
            <button type="button" data-tab="tab-about" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition-all cursor-pointer">About &amp; Education</button>
            <button type="button" data-tab="tab-labels" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition-all cursor-pointer">Skills, Exp &amp; Projects</button>
            <button type="button" data-tab="tab-credentials" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition-all cursor-pointer">Credentials &amp; Languages</button>
            <button type="button" data-tab="tab-contact" class="cms-tab-btn shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-sky-50 transition-all cursor-pointer">Contact</button>
        </div>

        <!-- ==================== TAB 1: NAVIGATION & FOOTER ==================== -->
        <div id="tab-nav" class="cms-tab-panel bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100">Site Title, Navigation Links &amp; Footer</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Browser Tab Title (&lt;title&gt;)</label>
                    <input type="text" name="site_title" value="{{ $settings['site_title'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Navbar Brand Text</label>
                    <input type="text" name="nav_brand" value="{{ $settings['nav_brand'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Brand Accent (Sky color)</label>
                    <input type="text" name="nav_brand_accent" value="{{ $settings['nav_brand_accent'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Home Link</label>
                    <input type="text" name="nav_home" value="{{ $settings['nav_home'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">About Link</label>
                    <input type="text" name="nav_about" value="{{ $settings['nav_about'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Skills Link</label>
                    <input type="text" name="nav_skills" value="{{ $settings['nav_skills'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Experience Link</label>
                    <input type="text" name="nav_experience" value="{{ $settings['nav_experience'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Projects Link</label>
                    <input type="text" name="nav_projects" value="{{ $settings['nav_projects'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Credentials Link</label>
                    <input type="text" name="nav_credentials" value="{{ $settings['nav_credentials'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Download CV Button</label>
                    <input type="text" name="nav_download_cv" value="{{ $settings['nav_download_cv'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Button</label>
                    <input type="text" name="nav_contact" value="{{ $settings['nav_contact'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Footer Left Text</label>
                    <input type="text" name="footer_left" value="{{ $settings['footer_left'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Footer Right Text</label>
                    <input type="text" name="footer_right" value="{{ $settings['footer_right'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: HERO & STATS ==================== -->
        <div id="tab-hero" class="cms-tab-panel hidden bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100">Hero Buttons, Portrait Badges &amp; 4 Highlight Cards</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Primary Button Text</label>
                    <input type="text" name="hero_btn_projects" value="{{ $settings['hero_btn_projects'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">CV Button Text</label>
                    <input type="text" name="hero_btn_cv" value="{{ $settings['hero_btn_cv'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Button Text</label>
                    <input type="text" name="hero_btn_contact" value="{{ $settings['hero_btn_contact'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Top Badge Value</label>
                    <input type="text" name="hero_badge_top_value" value="{{ $settings['hero_badge_top_value'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Top Badge Label</label>
                    <input type="text" name="hero_badge_top_label" value="{{ $settings['hero_badge_top_label'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bottom Badge Icon/Text</label>
                    <input type="text" name="hero_badge_bottom_value" value="{{ $settings['hero_badge_bottom_value'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bottom Badge Title</label>
                    <input type="text" name="hero_badge_bottom_title" value="{{ $settings['hero_badge_bottom_title'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bottom Badge Subtitle</label>
                    <input type="text" name="hero_badge_bottom_subtitle" value="{{ $settings['hero_badge_bottom_subtitle'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
            </div>

            <!-- Hero Stats Repeater -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-700">Highlight Stat Cards (Animated in order)</h4>
                    <button type="button" onclick="addHeroStatRow()" class="text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg cursor-pointer">+ Add Card</button>
                </div>
                <div id="hero-stats-list" class="space-y-3">
                    @foreach($heroStats as $i => $stat)
                        <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <input type="text" name="hero_stats[{{ $i }}][value]" value="{{ $stat['value'] ?? '' }}" placeholder="Value (e.g. 5+ Years)" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                            <input type="text" name="hero_stats[{{ $i }}][title]" value="{{ $stat['title'] ?? '' }}" placeholder="Title" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <input type="text" name="hero_stats[{{ $i }}][subtitle]" value="{{ $stat['subtitle'] ?? '' }}" placeholder="Subtitle" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: ABOUT & EDUCATION ==================== -->
        <div id="tab-about" class="cms-tab-panel hidden bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100">About Photo, Section Headings &amp; Education Card</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Section Eyebrow</label>
                    <input type="text" name="about_eyebrow" value="{{ $settings['about_eyebrow'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Summary Card Heading</label>
                    <input type="text" name="about_summary_title" value="{{ $settings['about_summary_title'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            <!-- About Photo Upload & Caption -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 p-4 rounded-2xl bg-sky-50/40 border border-sky-100 items-center">
                <div class="md:col-span-2 flex justify-center">
                    <img src="{{ str_starts_with($settings['about_photo'], 'images/') ? asset($settings['about_photo']) : asset('storage/' . $settings['about_photo']) }}" class="w-24 h-28 rounded-xl object-cover border border-sky-200 shadow-xs bg-white" alt="About Photo">
                </div>
                <div class="md:col-span-10 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Replace About Framed Photo</label>
                        <input type="file" name="about_photo_file" accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-sky-600 file:text-white cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Photo Caption Title</label>
                        <input type="text" name="about_photo_title" value="{{ $settings['about_photo_title'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Photo Caption Subtitle</label>
                        <input type="text" name="about_photo_subtitle" value="{{ $settings['about_photo_subtitle'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Photo Badge (#1)</label>
                        <input type="text" name="about_photo_badge" value="{{ $settings['about_photo_badge'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    </div>
                </div>
            </div>

            <!-- Education Card Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Education Badge</label>
                    <input type="text" name="edu_badge" value="{{ $settings['edu_badge'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Education Period</label>
                    <input type="text" name="edu_period" value="{{ $settings['edu_period'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Degree Title</label>
                    <input type="text" name="edu_degree" value="{{ $settings['edu_degree'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">University Name</label>
                    <input type="text" name="edu_university" value="{{ $settings['edu_university'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            <!-- Education Items Repeater -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-700">Education Highlights</h4>
                    <button type="button" onclick="addEduRow()" class="text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg cursor-pointer">+ Add Highlight</button>
                </div>
                <div id="edu-items-list" class="space-y-3">
                    @foreach($eduItems as $i => $edu)
                        <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <input type="text" name="edu_items[{{ $i }}][title]" value="{{ $edu['title'] ?? '' }}" placeholder="Title" class="md:col-span-5 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                            <input type="text" name="edu_items[{{ $i }}][subtitle]" value="{{ $edu['subtitle'] ?? '' }}" placeholder="Subtitle" class="md:col-span-6 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==================== TAB 4: SKILLS, EXP & PROJECTS LABELS ==================== -->
        <div id="tab-labels" class="cms-tab-panel hidden bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-8">
            <!-- Skills Section -->
            <div class="space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">02. Technical Skills Section</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Eyebrow</label>
                        <input type="text" name="skills_eyebrow" value="{{ $settings['skills_eyebrow'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heading</label>
                        <input type="text" name="skills_heading" value="{{ $settings['skills_heading'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle</label>
                        <input type="text" name="skills_subtitle" value="{{ $settings['skills_subtitle'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    </div>
                    <input type="text" name="skill_cat_languages" value="{{ $settings['skill_cat_languages'] }}" placeholder="Languages Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_frontend" value="{{ $settings['skill_cat_frontend'] }}" placeholder="Frontend Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_backend" value="{{ $settings['skill_cat_backend'] }}" placeholder="Backend Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_databases" value="{{ $settings['skill_cat_databases'] }}" placeholder="Databases Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_datascience" value="{{ $settings['skill_cat_datascience'] }}" placeholder="Data Science Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_delivery" value="{{ $settings['skill_cat_delivery'] }}" placeholder="Delivery Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="skill_cat_tools" value="{{ $settings['skill_cat_tools'] }}" placeholder="Tools Category" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs md:col-span-2">
                </div>
            </div>

            <!-- Experience Section -->
            <div class="space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">03. Experience Section</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="exp_eyebrow" value="{{ $settings['exp_eyebrow'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    <input type="text" name="exp_heading" value="{{ $settings['exp_heading'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    <input type="text" name="exp_current_badge" value="{{ $settings['exp_current_badge'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    <input type="text" name="exp_filter_all" value="{{ $settings['exp_filter_all'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="exp_filter_engineering" value="{{ $settings['exp_filter_engineering'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="exp_filter_academic" value="{{ $settings['exp_filter_academic'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="exp_filter_community" value="{{ $settings['exp_filter_community'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                </div>
            </div>

            <!-- Projects Section -->
            <div class="space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">04. Projects &amp; Systems Section</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="projects_eyebrow" value="{{ $settings['projects_eyebrow'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                    <input type="text" name="projects_heading" value="{{ $settings['projects_heading'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm md:col-span-2">
                    <input type="text" name="projects_filter_all" value="{{ $settings['projects_filter_all'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_filter_enterprise" value="{{ $settings['projects_filter_enterprise'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_filter_ai" value="{{ $settings['projects_filter_ai'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_filter_healthtech" value="{{ $settings['projects_filter_healthtech'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_filter_academic" value="{{ $settings['projects_filter_academic'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_featured_badge" value="{{ $settings['projects_featured_badge'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_tech_label" value="{{ $settings['projects_tech_label'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                    <input type="text" name="projects_live_btn" value="{{ $settings['projects_live_btn'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                </div>
            </div>
        </div>

        <!-- ==================== TAB 5: CREDENTIALS & LANGUAGES ==================== -->
        <div id="tab-credentials" class="cms-tab-panel hidden bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Section Eyebrow</label>
                    <input type="text" name="cred_eyebrow" value="{{ $settings['cred_eyebrow'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                    <input type="text" name="cred_heading" value="{{ $settings['cred_heading'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-sm">
                </div>
                <input type="text" name="cred_certs_title" value="{{ $settings['cred_certs_title'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold">
                <input type="text" name="cred_orgs_title" value="{{ $settings['cred_orgs_title'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold">
                <input type="text" name="cred_lang_title" value="{{ $settings['cred_lang_title'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold">
                <input type="text" name="cred_dob_value" value="{{ $settings['cred_dob_value'] }}" placeholder="Date of Birth" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
            </div>

            <!-- Certificates Repeater -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-700">Certificates &amp; Awards</h4>
                    <button type="button" onclick="addCertRow()" class="text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg cursor-pointer">+ Add Award</button>
                </div>
                <div id="certs-list" class="space-y-3">
                    @foreach($certs as $i => $cert)
                        <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <input type="text" name="certs[{{ $i }}][title]" value="{{ $cert['title'] ?? '' }}" placeholder="Award Title" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                            <input type="text" name="certs[{{ $i }}][meta]" value="{{ $cert['meta'] ?? '' }}" placeholder="Issuer / Year" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <input type="text" name="certs[{{ $i }}][description]" value="{{ $cert['description'] ?? '' }}" placeholder="Short Description" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Organizations Repeater -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-700">Organizations &amp; Memberships</h4>
                    <button type="button" onclick="addOrgRow()" class="text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg cursor-pointer">+ Add Membership</button>
                </div>
                <div id="orgs-list" class="space-y-3">
                    @foreach($orgs as $i => $org)
                        <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <input type="text" name="orgs[{{ $i }}][title]" value="{{ $org['title'] ?? '' }}" placeholder="Organization Name" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                            <input type="text" name="orgs[{{ $i }}][meta]" value="{{ $org['meta'] ?? '' }}" placeholder="Role / Year" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <input type="text" name="orgs[{{ $i }}][description]" value="{{ $org['description'] ?? '' }}" placeholder="Description" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Languages Repeater -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-700">Languages</h4>
                    <button type="button" onclick="addLangRow()" class="text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg cursor-pointer">+ Add Language</button>
                </div>
                <div id="langs-list" class="space-y-3">
                    @foreach($langs as $i => $lang)
                        <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <input type="text" name="langs[{{ $i }}][name]" value="{{ $lang['name'] ?? '' }}" placeholder="Language" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                            <input type="text" name="langs[{{ $i }}][level]" value="{{ $lang['level'] ?? '' }}" placeholder="Proficiency" class="md:col-span-5 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <input type="number" min="0" max="100" name="langs[{{ $i }}][percent]" value="{{ $lang['percent'] ?? 100 }}" placeholder="%" class="md:col-span-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                            <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==================== TAB 6: CONTACT ==================== -->
        <div id="tab-contact" class="cms-tab-panel hidden bg-white border-2 border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100">06. Contact Section Copy &amp; Labels</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Eyebrow</label>
                    <input type="text" name="contact_eyebrow" value="{{ $settings['contact_eyebrow'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Heading</label>
                    <input type="text" name="contact_heading" value="{{ $settings['contact_heading'] }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle</label>
                    <textarea name="contact_subtitle" rows="2" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">{{ $settings['contact_subtitle'] }}</textarea>
                </div>
                <input type="text" name="contact_email_label" value="{{ $settings['contact_email_label'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_phone_label" value="{{ $settings['contact_phone_label'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_linkedin_label" value="{{ $settings['contact_linkedin_label'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_linkedin_sub" value="{{ $settings['contact_linkedin_sub'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_youtube_label" value="{{ $settings['contact_youtube_label'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_youtube_sub" value="{{ $settings['contact_youtube_sub'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_facebook_link" value="{{ $settings['contact_facebook_link'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <input type="text" name="contact_cv_link" value="{{ $settings['contact_cv_link'] }}" class="bg-slate-50/70 border border-slate-200 rounded-xl px-3 py-2 text-xs">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl text-sm shadow-md shadow-sky-600/20 transition-all cursor-pointer">
                Save All Sections &amp; Content
            </button>
        </div>
    </form>
</div>

<script>
    // Tab switching
    const tabBtns = document.querySelectorAll('.cms-tab-btn');
    const tabPanels = document.querySelectorAll('.cms-tab-panel');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-tab');
            tabBtns.forEach(b => {
                b.classList.remove('bg-sky-600', 'text-white');
                b.classList.add('text-slate-600', 'hover:bg-sky-50');
            });
            btn.classList.add('bg-sky-600', 'text-white');
            btn.classList.remove('text-slate-600', 'hover:bg-sky-50');
            tabPanels.forEach(p => p.classList.toggle('hidden', p.id !== target));
        });
    });

    // Dynamic repeater counters
    let heroIdx = {{ count($heroStats) }};
    let eduIdx = {{ count($eduItems) }};
    let certIdx = {{ count($certs) }};
    let orgIdx = {{ count($orgs) }};
    let langIdx = {{ count($langs) }};

    function addHeroStatRow() {
        const i = heroIdx++;
        document.getElementById('hero-stats-list').insertAdjacentHTML('beforeend', `
            <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                <input type="text" name="hero_stats[${i}][value]" placeholder="Value" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                <input type="text" name="hero_stats[${i}][title]" placeholder="Title" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <input type="text" name="hero_stats[${i}][subtitle]" placeholder="Subtitle" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
            </div>`);
    }

    function addEduRow() {
        const i = eduIdx++;
        document.getElementById('edu-items-list').insertAdjacentHTML('beforeend', `
            <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                <input type="text" name="edu_items[${i}][title]" placeholder="Title" class="md:col-span-5 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                <input type="text" name="edu_items[${i}][subtitle]" placeholder="Subtitle" class="md:col-span-6 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
            </div>`);
    }

    function addCertRow() {
        const i = certIdx++;
        document.getElementById('certs-list').insertAdjacentHTML('beforeend', `
            <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                <input type="text" name="certs[${i}][title]" placeholder="Award Title" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                <input type="text" name="certs[${i}][meta]" placeholder="Issuer / Year" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <input type="text" name="certs[${i}][description]" placeholder="Short Description" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
            </div>`);
    }

    function addOrgRow() {
        const i = orgIdx++;
        document.getElementById('orgs-list').insertAdjacentHTML('beforeend', `
            <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                <input type="text" name="orgs[${i}][title]" placeholder="Organization Name" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                <input type="text" name="orgs[${i}][meta]" placeholder="Role / Year" class="md:col-span-3 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <input type="text" name="orgs[${i}][description]" placeholder="Description" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
            </div>`);
    }

    function addLangRow() {
        const i = langIdx++;
        document.getElementById('langs-list').insertAdjacentHTML('beforeend', `
            <div class="repeater-row grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                <input type="text" name="langs[${i}][name]" placeholder="Language" class="md:col-span-4 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-bold">
                <input type="text" name="langs[${i}][level]" placeholder="Proficiency" class="md:col-span-5 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <input type="number" min="0" max="100" name="langs[${i}][percent]" value="100" placeholder="%" class="md:col-span-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs">
                <button type="button" onclick="this.closest('.repeater-row').remove()" class="md:col-span-1 text-xs font-bold text-rose-600 hover:bg-rose-50 py-2 rounded-lg cursor-pointer">&times;</button>
            </div>`);
    }
</script>
@endsection
