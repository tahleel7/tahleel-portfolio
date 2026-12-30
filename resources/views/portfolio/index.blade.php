@extends('portfolio.layout')

@section('content')

    <!-- ==================== HERO SECTION ==================== -->
    <section id="hero" class="relative min-h-[92vh] flex items-center overflow-hidden bg-white bg-sky-grid pt-24 pb-16">
        @if(!empty($profile->hero_bg_image))
            @php
                $heroBgUrl = str_starts_with($profile->hero_bg_image, 'images/')
                    ? asset($profile->hero_bg_image)
                    : asset('storage/' . $profile->hero_bg_image);
            @endphp
            <div class="pointer-events-none absolute inset-0 z-0">
                <img src="{{ $heroBgUrl }}" class="w-full h-full object-cover opacity-20" alt="Hero Background">
                <div class="absolute inset-0 bg-gradient-to-b from-white/75 via-white/60 to-white/95"></div>
            </div>
        @endif
        <!-- Soft Sky Ambient Glows -->
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sky-100/70 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-sky-50/90 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Intro & Summary -->
                <div class="lg:col-span-7 text-center lg:text-left order-2 lg:order-1">
                    <h1 data-aos="fade-up" class="text-[1.28rem] sm:text-[1.85rem] md:text-[2.15rem] lg:text-[2.1rem] xl:text-[2.5rem] font-black text-slate-900 leading-tight tracking-tight whitespace-nowrap mb-3">
                        {{ $profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas' }}
                    </h1>
                    <p data-aos="fade-up" data-aos-delay="80" class="text-base sm:text-xl md:text-2xl font-bold text-sky-600 mb-5">
                        {{ $profile->hero_subtitle ?? 'Full Stack Software Engineer · Data Science & AI · University Teaching Assistant' }}
                    </p>

                    <p data-aos="fade-up" data-aos-delay="150" class="text-slate-600 text-sm sm:text-base leading-relaxed mb-7 max-w-2xl mx-auto lg:mx-0">
                        {{ $profile->hero_bio ?? 'Software Engineer with 5 years of experience in planning, analyzing, designing, developing, and deploying professional web, mobile, and desktop applications. Proven expertise in full-stack web development using modern frameworks, alongside a strong academic background and practical experience in Data Science, Data Mining, and Machine Learning fields. Driven to transform complex ideas into highly efficient, scalable, and user-centric applications.' }}
                    </p>

                    <!-- Quick Metadata Pills -->
                    <div data-aos="fade-up" data-aos-delay="200" class="flex flex-wrap justify-center lg:justify-start gap-2.5 mb-8 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
                            <svg class="w-3.5 h-3.5 text-sky-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            {{ $profile->location ?? 'Mamora, Khartoum, Sudan' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
                            <svg class="w-3.5 h-3.5 text-sky-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            {{ $profile->phone ?? '0110923027 - 0900935296' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
                            <svg class="w-3.5 h-3.5 text-sky-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0l-7.5-4.615a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            {{ $profile->email ?? 'tahleelnazar168@gmail.com' }}
                        </span>
                    </div>

                    <!-- Primary CTAs -->
                    <div data-aos="fade-up" data-aos-delay="250" class="flex flex-wrap justify-center lg:justify-start gap-3">
                        <a href="#projects" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 shadow-md shadow-sky-600/20 text-sm inline-flex items-center gap-2">
                            <span>{{ $settings['hero_btn_projects'] ?? 'Explore Projects' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('portfolio.download-cv') }}" class="bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-700 font-semibold px-6 py-3 rounded-xl transition-all duration-300 text-sm inline-flex items-center gap-2">
                            <span>{{ $settings['hero_btn_cv'] ?? 'Download CV (PDF)' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        </a>
                        <a href="#contact" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold px-6 py-3 rounded-xl transition-all duration-300 text-sm">
                            {{ $settings['hero_btn_contact'] ?? 'Contact Me' }}
                        </a>
                    </div>
                </div>

                <!-- Right: Portrait Card -->
                <div class="lg:col-span-5 flex justify-center order-1 lg:order-2" data-aos="zoom-in" data-aos-delay="150">
                    <div class="relative p-2 rounded-[2rem] border border-sky-200/80 bg-white shadow-xl shadow-sky-900/8">
                        <!-- Subtle outer professional corner/ring accent -->
                        <div class="relative w-72 h-80 sm:w-80 sm:h-[360px] md:w-[360px] md:h-[400px] rounded-3xl bg-white p-2.5 border-2 border-sky-300/80 shadow-inner">
                            <div class="w-full h-full rounded-2xl overflow-hidden bg-white">
                                <img src="{{ $profile->profile_image && $profile->profile_image !== 'images/haloo_pic.jpg' ? (str_starts_with($profile->profile_image, 'images/') ? asset($profile->profile_image) : asset('storage/' . $profile->profile_image)) : asset('images/portrait-hero.jpg') }}" class="w-full h-full object-cover object-center" alt="{{ $profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas' }}">
                            </div>
                        </div>

                        <!-- Floating Academic Distinction Badge -->
                        <div class="hidden sm:flex items-center gap-3 absolute -bottom-4 -left-6 bg-white border border-sky-200 rounded-2xl px-4 py-3 shadow-lg shadow-sky-900/10">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-black text-base border border-sky-100">
                                {{ $settings['hero_badge_bottom_value'] ?? '1st' }}
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-900">{{ $settings['hero_badge_bottom_title'] ?? 'First Class Honours' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $settings['hero_badge_bottom_subtitle'] ?? 'B.Sc. CS · GPA 3.21 / 4.0' }}</div>
                            </div>
                        </div>

                        <!-- Floating Experience Badge -->
                        <div class="hidden sm:flex items-center gap-2.5 absolute -top-4 -right-4 bg-sky-600 text-white rounded-2xl px-4 py-2.5 shadow-lg shadow-sky-600/25">
                            <span class="text-lg font-black">{{ $settings['hero_badge_top_value'] ?? '5+' }}</span>
                            <span class="text-[11px] font-semibold leading-tight">{!! nl2br(e(str_replace(' ', "\n", $settings['hero_badge_top_label'] ?? 'Years Experience'))) !!}</span>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $heroStatsList = \App\Models\SiteSetting::decodeJson($settings['hero_stats_json'] ?? null, [
                    ['value' => '5+ Years', 'title' => 'Full-Stack Engineering', 'subtitle' => 'Web, Mobile & Offline Desktop'],
                    ['value' => 'Rank #1', 'title' => 'CS Department (SUST)', 'subtitle' => '6x College Honours List'],
                    ['value' => '10+', 'title' => 'Systems & AI Models', 'subtitle' => 'ERPs, Portals, CNN & BiLSTM'],
                    ['value' => '8 Roles', 'title' => 'Industry & Academia', 'subtitle' => 'Engineer, TA & Content Creator'],
                ]);
            @endphp
            <!-- Key Highlights Strip (Staggered Reveal on Reload) -->
            <div class="mt-14 grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($heroStatsList as $sIdx => $stat)
                    <div data-aos="fade-up" data-aos-delay="{{ 100 + ($sIdx * 150) }}" data-aos-offset="0" class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-5 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300">
                        <div class="text-2xl font-black text-sky-600">{{ $stat['value'] ?? '' }}</div>
                        <div class="text-xs font-bold text-slate-900 mt-1">{{ $stat['title'] ?? '' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $stat['subtitle'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==================== 01. ABOUT & EDUCATION ==================== -->
    <section id="about" class="py-20 bg-sky-50/40 border-y border-sky-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12" data-aos="fade-up">
                <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['about_eyebrow'] ?? '01 . About & Education' }}</span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1">{{ $profile->about_heading ?? 'Academic Excellence & Engineering Craft' }}</h2>
            </div>

            @php
                $aboutPhotoPath = $settings['about_photo'] ?? 'images/about-achievement.jpg';
                $aboutPhotoUrl = str_starts_with($aboutPhotoPath, 'images/') ? asset($aboutPhotoPath) : asset('storage/' . $aboutPhotoPath);
                $eduItemsList = \App\Models\SiteSetting::decodeJson($settings['edu_items_json'] ?? null, [
                    ['title' => 'First Class Honours', 'subtitle' => 'Ranked 1st in CS Department'],
                    ['title' => 'GPA: 3.21 / 4.0', 'subtitle' => 'Sustained Excellence'],
                    ['title' => 'Honours List', 'subtitle' => '6 consecutive years (2017–2023)'],
                ]);
            @endphp
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Left: Professional Framed Achievement Photo -->
                <div class="lg:col-span-4 flex flex-col" data-aos="fade-up">
                    <div class="relative h-full bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-3xl p-3 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col justify-between">
                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-b from-sky-50 to-white border border-sky-100 aspect-[3/4] sm:aspect-[4/5] lg:aspect-auto lg:flex-1 lg:min-h-[420px]">
                            <img src="{{ $aboutPhotoUrl }}" class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-[1.02]" alt="{{ $settings['about_photo_title'] ?? 'Academic Excellence' }}">
                            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-900/60 via-slate-900/20 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2 bg-white/95 backdrop-blur-sm border border-sky-100 rounded-xl px-3.5 py-2.5 shadow-sm">
                                <div>
                                    <div class="text-xs font-extrabold text-slate-900">{{ $settings['about_photo_title'] ?? 'Academic Excellence' }}</div>
                                    <div class="text-[11px] font-medium text-sky-700">{{ $settings['about_photo_subtitle'] ?? '4x Certificate of Appreciation · SUST' }}</div>
                                </div>
                                <span class="shrink-0 w-8 h-8 rounded-lg bg-sky-50 text-sky-600 border border-sky-200/70 flex items-center justify-center text-xs font-black">
                                    {{ $settings['about_photo_badge'] ?? '#1' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Professional Narrative + Education Card -->
                <div class="lg:col-span-8 flex flex-col gap-6">
                    <!-- Professional Narrative -->
                    <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 sm:p-8 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300" data-aos="fade-up" data-aos-delay="50">
                        <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center border border-sky-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </span>
                            {{ $settings['about_summary_title'] ?? 'Professional Summary' }}
                        </h3>
                        <div class="text-slate-600 text-sm sm:text-base leading-relaxed space-y-4">
                            {!! nl2br(e($profile->about_text ?? "Software Engineer with 5 years of experience in planning, analyzing, designing, developing, and deploying professional web, mobile, and desktop applications.\nGraduated with First Class Honours—ranking 1st in the Computer Science Department at Sudan University of Science and Technology—and currently serving as a Full-Stack Software Engineer and University Teaching Assistant.\nMy graduation project (Developing a Pharmacy System for Ordering and Delivering Medicines using Drone) was awarded Grade \"A\" and the College Scientific Innovation Award for integrating Flutter, Laravel, and autonomous Arduino/sensor-based hardware.\nMy expertise spans full-stack engineering (Laravel, PHP, Tailwind CSS, Alpine.js, Flutter, NativePHP/Electron.js), Requirements Engineering (BRD, SRS, UAT), and Data Science, Data Mining, and Deep Learning.")) !!}
                        </div>
                    </div>

                    <!-- Education Card -->
                    <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 sm:p-8 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="absolute top-0 right-0 w-28 h-28 bg-sky-50 rounded-bl-full -z-0"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 bg-sky-50 border border-sky-200 px-3 py-1 rounded-full">
                                    {{ $settings['edu_badge'] ?? 'Education' }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500 font-mono">{{ $settings['edu_period'] ?? 'Oct 2017 – Mar 2023' }}</span>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900 leading-snug">
                                {{ $settings['edu_degree'] ?? 'Bachelor of Science (Honours) in Computer Science' }}
                            </h3>
                            <p class="text-sm font-semibold text-sky-600 mt-1">
                                {{ $settings['edu_university'] ?? 'Sudan University of Science and Technology (SUST)' }}
                            </p>

                            <ul class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm text-slate-600">
                                @foreach($eduItemsList as $edu)
                                    <li class="flex items-start gap-2 bg-sky-50/50 border border-sky-100 rounded-xl p-3">
                                        <span class="mt-0.5 w-5 h-5 rounded-full bg-sky-100 text-sky-700 flex items-center justify-center shrink-0 text-xs font-bold">✓</span>
                                        <span><strong class="text-slate-900 block">{{ $edu['title'] ?? '' }}</strong>{{ $edu['subtitle'] ?? '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 02. TECHNICAL SKILLS ==================== -->
    <section id="tech-stack" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12" data-aos="fade-up">
                <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['skills_eyebrow'] ?? '02 . Technical Skills' }}</span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1">{{ $settings['skills_heading'] ?? 'Core Technologies & Engineering Capabilities' }}</h2>
                <p class="text-slate-500 text-sm mt-2 max-w-2xl">{{ $settings['skills_subtitle'] ?? 'Full-spectrum stack covering languages, web & mobile frameworks, offline desktop packaging, databases, AI/ML, and product delivery.' }}</p>
            </div>

            @php
                $cvSkillGroups = [
                    [
                        'title' => $settings['skill_cat_languages'] ?? 'Programming Languages',
                        'icon' => 'M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5',
                        'items' => $skills->get('languages', collect())->isNotEmpty()
                            ? $skills->get('languages')->pluck('name')->toArray()
                            : ['PHP', 'Python', 'JavaScript', 'Dart', 'Java', 'SQL'],
                    ],
                    [
                        'title' => $settings['skill_cat_frontend'] ?? 'Frontend & Mobile',
                        'icon' => 'M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42',
                        'items' => $skills->get('frontend', collect())->isNotEmpty()
                            ? $skills->get('frontend')->pluck('name')->toArray()
                            : ['Tailwind CSS', 'Alpine.js', 'Bootstrap', 'HTML5', 'CSS3', 'Flutter'],
                    ],
                    [
                        'title' => $settings['skill_cat_backend'] ?? 'Backend & Desktop',
                        'icon' => 'M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7',
                        'items' => $skills->get('backend', collect())->isNotEmpty()
                            ? $skills->get('backend')->pluck('name')->toArray()
                            : ['Laravel', 'RESTful APIs', 'NativePHP', 'MVC Architecture', 'Electron.js'],
                    ],
                    [
                        'title' => $settings['skill_cat_databases'] ?? 'Databases & Storage',
                        'icon' => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75',
                        'items' => $skills->get('databases', collect())->isNotEmpty()
                            ? $skills->get('databases')->pluck('name')->toArray()
                            : ['MySQL', 'SQLite', 'Firebase'],
                    ],
                    [
                        'title' => $settings['skill_cat_datascience'] ?? 'Data Science & AI',
                        'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5',
                        'items' => $skills->get('datascience', collect())->isNotEmpty()
                            ? $skills->get('datascience')->pluck('name')->toArray()
                            : ['Machine Learning', 'Deep Learning', 'Data Mining'],
                    ],
                    [
                        'title' => $settings['skill_cat_delivery'] ?? 'Quality & Product Delivery',
                        'icon' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
                        'items' => $skills->get('delivery', collect())->isNotEmpty()
                            ? $skills->get('delivery')->pluck('name')->toArray()
                            : ['Requirements Engineering (BRD, SRS)', 'User Acceptance Testing (UAT)', 'Quality Assurance (QA)', 'Agile'],
                    ],
                    [
                        'title' => $settings['skill_cat_tools'] ?? 'Tools & Platforms',
                        'icon' => 'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z',
                        'items' => $skills->get('tools', collect())->isNotEmpty()
                            ? $skills->get('tools')->pluck('name')->toArray()
                            : ['Git', 'GitHub', 'VS Code', 'Antigravity', 'Railway', 'WHM & cPanel'],
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cvSkillGroups as $idx => $group)
                    <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300 {{ $idx === 6 ? 'md:col-span-2 lg:col-span-3' : '' }}" data-aos="fade-up" data-aos-delay="{{ $idx * 90 }}">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}"/>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900">{{ $group['title'] }}</h3>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($group['items'] as $item)
                                <span class="text-xs font-medium bg-sky-50/80 text-sky-800 border border-sky-200/70 px-3 py-1.5 rounded-lg">
                                    {{ $item }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==================== 03. WORK EXPERIENCE & VOLUNTEERING ==================== -->
    <section id="experience" class="py-20 bg-sky-50/40 border-y border-sky-100">
        <div class="max-w-5xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-aos="fade-up">
                <div>
                    <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['exp_eyebrow'] ?? '03 . Experience & Volunteering' }}</span>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1">{{ $settings['exp_heading'] ?? 'Career Timeline' }}</h2>
                </div>

                <!-- Experience Filter Tabs -->
                <div class="flex flex-wrap gap-2" id="exp-filters">
                    <button type="button" data-filter="all" class="exp-filter-btn active px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-sky-600 text-white transition-all cursor-pointer">{{ $settings['exp_filter_all'] ?? 'All Roles' }}</button>
                    <button type="button" data-filter="engineering" class="exp-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['exp_filter_engineering'] ?? 'Engineering' }}</button>
                    <button type="button" data-filter="academic" class="exp-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['exp_filter_academic'] ?? 'Academic & Teaching' }}</button>
                    <button type="button" data-filter="community" class="exp-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['exp_filter_community'] ?? 'Community' }}</button>
                </div>
            </div>

            @php
                $cvExperiences = [
                    [
                        'role' => 'Full-Stack Software Engineer',
                        'organization' => 'Al Fajr College | ICT Department',
                        'period' => 'October 2026 – Present',
                        'is_current' => true,
                        'category' => 'engineering',
                        'bullets' => [
                            'Currently optimizing and enhancing the college website to improve performance, user experience, and global visibility.',
                            'Improving SEO, mobile responsiveness, and content structure to boost international ranking.',
                            'Managing WHM and all cPanel accounts, backups.',
                            'Led the end-to-end lifecycle of the Faculty and Researchers Portal (https://staff.fajr.edu.sd), taking it from initial ideation, planning, and requirements analysis to full-stack development, deployment, and launch.',
                            'Architected and implemented both frontend and backend workflows, ensuring responsive UI/UX, bilingual support, and reliable institutional data management.',
                            'Delivered hands-on onboarding and training sessions for faculty members and researchers to drive adoption and smooth usage.',
                            'Administered portal maintenance and search engine indexing to support visibility and ongoing operational stability.',
                        ],
                    ],
                    [
                        'role' => 'Teaching Assistant',
                        'organization' => 'Information Technology Department | Ibn Khaldoon College',
                        'period' => 'November 2026 – Present',
                        'is_current' => true,
                        'category' => 'academic',
                        'bullets' => [
                            'Instructed and supervised undergraduate students during practical IT laboratory sessions, guiding them through hands-on exercises and technical troubleshooting.',
                            'Assisted students in applying theoretical concepts to practical coursework, evaluating lab assignments, and providing constructive feedback.',
                        ],
                    ],
                    [
                        'role' => 'Full-Stack Developer',
                        'organization' => 'Smart Solution Company',
                        'period' => 'July 2026',
                        'is_current' => false,
                        'category' => 'engineering',
                        'bullets' => [
                            'Conducted discovery meetings with clients to gather business requirements.',
                            'Analyzed business requirements and created BRDs (Business Requirements Documents) for projects.',
                            'Performed data analysis to extract insights and support data-driven decisions.',
                            'Localized the company website to support multiple languages to reach a wider audience.',
                            'Implemented security-related tasks to improve application safety and protect user data.',
                            'Enhanced and optimized UI/UX interfaces to improve user experience and accessibility.',
                            'Conducted UAT and user onboarding sessions, ensuring feature stability and formal client acceptance.',
                            'Developed and maintained both frontend and backend features for client projects.',
                        ],
                    ],
                    [
                        'role' => 'Full-Stack Web Developer (Freelance)',
                        'organization' => 'Self-Employed',
                        'period' => '2023 – Present',
                        'is_current' => true,
                        'category' => 'engineering',
                        'bullets' => [
                            'Developed and deployed custom web applications using Laravel, MySQL, and Tailwind CSS, managing the full SDLC from client requirements to production.',
                            'Converted Laravel web applications into cross-platform desktop applications using Electron.js and NativePHP, delivering standalone (.exe) executables optimized for 100% offline functionality.',
                            'Led the end-to-end project lifecycle ensuring on-time delivery.',
                        ],
                    ],
                    [
                        'role' => 'Teaching Assistant – Computer Science and Information Technology College',
                        'organization' => 'Sudan University of Science and Technology',
                        'period' => '2025 – Present',
                        'is_current' => true,
                        'category' => 'academic',
                        'bullets' => [
                            'Instruct and supervise computer science lab sessions and evaluate undergraduate coursework.',
                            'Mentor students through hands-on projects and continuous technical follow-ups, enhancing their practical programming and skills.',
                        ],
                    ],
                    [
                        'role' => 'Educational Content Creator',
                        'organization' => 'YouTube (@tahleel1003)',
                        'period' => '2025 – Present',
                        'is_current' => true,
                        'category' => 'community',
                        'bullets' => [
                            'Produced a comprehensive, hands-on Data Mining tutorial playlist, explaining theoretical Data Mining concepts and their practical implementation (Python-based).',
                            'Fostered active engagement within the online student community, addressing technical queries and clarifying core data mining concepts, achieving 100% positive feedback from students.',
                        ],
                    ],
                    [
                        'role' => 'Core Team Member',
                        'organization' => 'Google Developer Student Clubs (GDSC - OIU)',
                        'period' => '2023 – 2024',
                        'is_current' => false,
                        'category' => 'community',
                        'bullets' => [
                            'Led content strategy and planned for 10+ tech events, courses & conferences.',
                        ],
                    ],
                    [
                        'role' => 'Student Academic Coordinator',
                        'organization' => 'Computer Science Department | SUST',
                        'period' => '2019 – 2023',
                        'is_current' => false,
                        'category' => 'academic',
                        'bullets' => [
                            'Appointed by Head of Department to coordinate academic operations for 50+ CS undergraduates across 8 core courses per semester, serving as official liaison between faculty and student body.',
                            'Centralized and digitized lecture material distribution via (WhatsApp / Telegram channels), establishing a structured repository that improved resource accessibility by 90% and reduced faculty workload.',
                        ],
                    ],
                ];

                $displayExperiences = $experiences->isNotEmpty()
                    ? $experiences->map(function ($exp) {
                        $roleLower = strtolower($exp->role . ' ' . $exp->organization);
                        $cat = 'engineering';
                        if (str_contains($roleLower, 'teaching') || str_contains($roleLower, 'teacher') || str_contains($roleLower, 'coordinator')) {
                            $cat = 'academic';
                        } elseif (str_contains($roleLower, 'youtube') || str_contains($roleLower, 'gdsc') || str_contains($roleLower, 'content')) {
                            $cat = 'community';
                        }
                        return [
                            'role' => $exp->role,
                            'organization' => $exp->organization,
                            'period' => $exp->period,
                            'is_current' => $exp->is_current,
                            'category' => $cat,
                            'bullets' => $exp->responsibilities_array,
                        ];
                    })->toArray()
                    : $cvExperiences;
            @endphp

            <div class="relative border-l-2 border-sky-200 ml-3 sm:ml-4 space-y-6">
                @foreach($displayExperiences as $exp)
                    <div class="exp-card relative pl-7 sm:pl-9" data-category="{{ $exp['category'] }}" data-aos="fade-up">
                        <div class="absolute -left-[9px] top-6 w-4 h-4 rounded-full {{ $exp['is_current'] ? 'bg-sky-500 ring-4 ring-sky-100' : 'bg-slate-300 ring-4 ring-white' }}"></div>
                        <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-mono font-semibold px-3 py-1 rounded-full {{ $exp['is_current'] ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $exp['period'] }}
                                </span>
                                @if($exp['is_current'])
                                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">{{ $settings['exp_current_badge'] ?? 'Current' }}</span>
                                @endif
                            </div>

                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $exp['role'] }}</h3>
                            @if(!empty($exp['organization']))
                                <p class="text-xs sm:text-sm font-semibold text-sky-600 mt-0.5">{{ $exp['organization'] }}</p>
                            @endif

                            @if(!empty($exp['bullets']))
                                <ul class="mt-4 space-y-2 text-xs sm:text-sm text-slate-600">
                                    @foreach($exp['bullets'] as $bullet)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-sky-500 font-bold mt-0.5">&bull;</span>
                                            <span>{{ $bullet }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==================== 04. PERSONAL & FEATURED PROJECTS ==================== -->
    <section id="projects" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-aos="fade-up">
                <div>
                    <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['projects_eyebrow'] ?? '04 . Portfolio & Systems' }}</span>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1">{{ $settings['projects_heading'] ?? 'Featured Systems & Research Projects' }}</h2>
                </div>

                <!-- Project Filter Tabs -->
                <div class="flex flex-wrap gap-2" id="project-filters">
                    <button type="button" data-filter="all" class="proj-filter-btn active px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-sky-600 text-white transition-all cursor-pointer">{{ $settings['projects_filter_all'] ?? 'All Projects' }}</button>
                    <button type="button" data-filter="enterprise" class="proj-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['projects_filter_enterprise'] ?? 'Enterprise & Web' }}</button>
                    <button type="button" data-filter="ai" class="proj-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['projects_filter_ai'] ?? 'AI & Deep Learning' }}</button>
                    <button type="button" data-filter="healthtech" class="proj-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['projects_filter_healthtech'] ?? 'Desktop & HealthTech' }}</button>
                    <button type="button" data-filter="academic" class="proj-filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition-all cursor-pointer">{{ $settings['projects_filter_academic'] ?? 'Academic & Early' }}</button>
                </div>
            </div>

            @php
                $detectProjectCategory = function ($project) {
                    $haystack = strtolower($project->title . ' ' . $project->tech_stack . ' ' . $project->description);
                    if (str_contains($haystack, 'cnn') || str_contains($haystack, 'bilstm') || str_contains($haystack, 'deep learning') || str_contains($haystack, 'expert system')) {
                        return 'ai';
                    }
                    if (str_contains($haystack, 'laboratory') || str_contains($haystack, 'drone') || str_contains($haystack, 'pharmacy') || str_contains($haystack, 'healthtech')) {
                        return 'healthtech';
                    }
                    if (str_contains($haystack, 'students result') || str_contains($haystack, 'restaurant')) {
                        return 'academic';
                    }
                    return 'enterprise';
                };

                $mediaProjects = $projects->filter(function ($p) {
                    return !empty($p->image) || $p->media->count() > 0;
                });
                $textProjects = $projects->filter(function ($p) {
                    return empty($p->image) && $p->media->count() === 0;
                });
            @endphp

            <!-- Projects WITH Media: Prominent Gallery & Video Stage -->
            @if($mediaProjects->isNotEmpty())
                <div class="space-y-8 mb-12">
                    @foreach($mediaProjects as $project)
                        @php
                            $galleryImages = collect();
                            if (!empty($project->image)) {
                                $galleryImages->push(asset('storage/' . $project->image));
                            }
                            foreach ($project->media->where('type', 'image') as $mediaImg) {
                                $galleryImages->push(asset('storage/' . $mediaImg->file_path));
                            }
                            $projectVideos = $project->media->where('type', 'video')->values();
                            $hasImages = $galleryImages->count() > 0;
                            $hasVideos = $projectVideos->count() > 0;
                            $projCat = $detectProjectCategory($project);
                        @endphp

                        <div data-aos="fade-up" class="proj-card bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-3xl overflow-hidden shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300 grid grid-cols-1 lg:grid-cols-12" data-category="{{ $projCat }}">
                            <!-- Left/Top: Prominent Media Stage (7 cols) -->
                            <div class="lg:col-span-7 bg-slate-50/70 border-b lg:border-b-0 lg:border-r border-sky-100 p-4 sm:p-5 flex flex-col justify-between">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div class="inline-flex items-center gap-1.5 bg-white border border-sky-100 p-1 rounded-xl shadow-2xs">
                                        @if($hasImages)
                                            <button type="button" onclick="switchMediaTab('{{ $project->id }}', 'images')" id="tab-images-{{ $project->id }}" class="media-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-600 text-white transition-all cursor-pointer flex items-center gap-1.5">
                                                <span>🖼️</span>
                                                <span>Images ({{ $galleryImages->count() }})</span>
                                            </button>
                                        @endif
                                        @if($hasVideos)
                                            <button type="button" onclick="switchMediaTab('{{ $project->id }}', 'videos')" id="tab-videos-{{ $project->id }}" class="media-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold {{ $hasImages ? 'text-slate-600 hover:bg-sky-50' : 'bg-sky-600 text-white' }} transition-all cursor-pointer flex items-center gap-1.5">
                                                <span>🎬</span>
                                                <span>Videos ({{ $projectVideos->count() }})</span>
                                            </button>
                                        @endif
                                    </div>

                                    @if($hasImages)
                                        <span id="counter-{{ $project->id }}" class="text-xs font-mono font-semibold text-sky-700 bg-sky-50 border border-sky-200/70 px-2.5 py-1 rounded-lg">
                                            1 / {{ $galleryImages->count() }}
                                        </span>
                                    @endif
                                </div>

                                @if($hasImages)
                                    <div id="panel-images-{{ $project->id }}" class="space-y-3">
                                        <div class="relative w-full aspect-[16/10] min-h-[260px] sm:min-h-[340px] bg-white rounded-2xl border border-sky-100 overflow-hidden shadow-inner group/carousel" id="carousel-{{ $project->id }}">
                                            <div class="absolute inset-0 flex transition-transform duration-500 ease-out slider-track" style="transform: translateX(0%);">
                                                @foreach($galleryImages as $index => $imgUrl)
                                                    <div class="w-full h-full shrink-0 select-none slide relative cursor-zoom-in" onclick="openLightbox('{{ $project->id }}', {{ $index }})">
                                                        <img src="{{ $imgUrl }}" class="w-full h-full object-cover transition-transform duration-500 group-hover/carousel:scale-[1.01]" alt="{{ $project->title }} — Image {{ $index + 1 }}">
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button type="button" onclick="openLightbox('{{ $project->id }}')" class="absolute top-3 right-3 z-20 bg-white/90 hover:bg-sky-600 hover:text-white text-slate-700 border border-sky-100 px-2.5 py-1.5 rounded-xl text-xs font-semibold shadow-md transition-all cursor-pointer flex items-center gap-1" title="View Fullscreen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                                                <span class="hidden sm:inline">Expand</span>
                                            </button>

                                            @if($galleryImages->count() > 1)
                                                <button type="button" onclick="moveSlide('{{ $project->id }}', -1)" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-sky-600 text-slate-800 hover:text-white border border-sky-100 shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer" aria-label="Previous Image">
                                                    &larr;
                                                </button>
                                                <button type="button" onclick="moveSlide('{{ $project->id }}', 1)" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-sky-600 text-slate-800 hover:text-white border border-sky-100 shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer" aria-label="Next Image">
                                                    &rarr;
                                                </button>
                                            @endif
                                        </div>

                                        @if($galleryImages->count() > 1)
                                            <div class="flex gap-2.5 overflow-x-auto pb-1 thumbs-container" id="thumbs-{{ $project->id }}">
                                                @foreach($galleryImages as $index => $imgUrl)
                                                    <button type="button" onclick="goToSlide('{{ $project->id }}', {{ $index }})" class="thumb-btn relative shrink-0 w-20 h-14 sm:w-24 sm:h-16 rounded-xl overflow-hidden border-2 transition-all duration-200 cursor-pointer {{ $index === 0 ? 'border-sky-500 ring-2 ring-sky-200 opacity-100' : 'border-transparent opacity-65 hover:opacity-100' }}">
                                                        <img src="{{ $imgUrl }}" class="w-full h-full object-cover" alt="Thumbnail {{ $index + 1 }}">
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if($hasVideos)
                                    <div id="panel-videos-{{ $project->id }}" class="{{ $hasImages ? 'hidden' : '' }} space-y-3">
                                        <div class="w-full aspect-video min-h-[260px] sm:min-h-[340px] rounded-2xl overflow-hidden border border-sky-200 bg-slate-950 shadow-inner">
                                            <video id="video-player-{{ $project->id }}" controls preload="metadata" class="w-full h-full">
                                                <source src="{{ asset('storage/' . $projectVideos->first()->file_path) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>

                                        @if($projectVideos->count() > 1)
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($projectVideos as $vIndex => $videoItem)
                                                    <button type="button" onclick="switchProjectVideo('{{ $project->id }}', '{{ asset('storage/' . $videoItem->file_path) }}', this)" class="video-pill-{{ $project->id }} px-3 py-1.5 rounded-xl text-xs font-semibold border transition-all cursor-pointer {{ $vIndex === 0 ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-200 hover:border-sky-300' }}">
                                                        📹 Demo Video {{ $vIndex + 1 }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Right/Bottom: Project Information (5 cols) -->
                            <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700 bg-sky-50 border border-sky-200/70 px-3 py-1 rounded-full">
                                            {{ $settings['projects_featured_badge'] ?? 'Featured Project' }}
                                        </span>
                                        @if($hasImages)
                                            <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ $galleryImages->count() }} Photos</span>
                                        @endif
                                        @if($hasVideos)
                                            <span class="text-[11px] font-semibold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-full">{{ $projectVideos->count() }} Video(s)</span>
                                        @endif
                                    </div>

                                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-3">{{ $project->title }}</h3>
                                    <p class="text-slate-600 text-sm leading-relaxed mb-6 whitespace-pre-line">{{ $project->description }}</p>
                                </div>

                                <div class="pt-5 border-t border-slate-100">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">{{ $settings['projects_tech_label'] ?? 'Technologies Used' }}</div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(explode(',', $project->tech_stack) as $tech)
                                            <span class="text-xs bg-sky-50 text-sky-800 border border-sky-200/70 px-3 py-1 rounded-lg font-medium">{{ trim($tech) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- All Other Projects from Database (Fully editable in Admin -> Projects) -->
            @if($textProjects->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($textProjects as $project)
                        @php
                            $projCat = $detectProjectCategory($project);
                            $lines = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $project->description)))));
                            $subtitle = count($lines) > 1 ? $lines[0] : ($settings['projects_featured_badge'] ?? 'Featured Project');
                            $bullets = count($lines) > 1 ? array_slice($lines, 1) : $lines;

                            $liveUrl = null;
                            if (preg_match('/https?:\/\/[^\s]+/i', $subtitle, $matches)) {
                                $liveUrl = rtrim($matches[0], '.,)');
                                $subtitle = trim(preg_replace('/\s*[—–-]\s*https?:\/\/[^\s]+/iu', '', $subtitle));
                            }
                        @endphp
                        <div class="proj-card bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" data-category="{{ $projCat }}" data-aos="fade-up">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700 bg-sky-50 border border-sky-200/70 px-2.5 py-0.5 rounded-full">
                                        {{ $subtitle }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-extrabold text-slate-900 mb-3">{{ $project->title }}</h3>

                                <ul class="space-y-2 text-xs sm:text-sm text-slate-600 mb-5">
                                    @foreach($bullets as $point)
                                        <li class="flex items-start gap-2">
                                            <span class="text-sky-500 font-bold mt-0.5">&bull;</span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(explode(',', $project->tech_stack) as $t)
                                        <span class="text-[11px] bg-slate-50 text-slate-700 border border-slate-200 px-2.5 py-0.5 rounded-md font-medium">{{ trim($t) }}</span>
                                    @endforeach
                                </div>

                                @if($liveUrl)
                                    <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg transition-colors shrink-0">
                                        <span>{{ $settings['projects_live_btn'] ?? 'Live Site' }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($projects->isEmpty())
                <div class="bg-sky-50/50 border border-sky-100 rounded-2xl p-10 text-center text-slate-500 text-sm">
                    No projects added yet. Add projects from the Admin Dashboard.
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== 05. CERTIFICATES, ORGANIZATIONS & LANGUAGES ==================== -->
    @php
        $certsList = \App\Models\SiteSetting::decodeJson($settings['certs_json'] ?? null, []);
        $orgsList = \App\Models\SiteSetting::decodeJson($settings['orgs_json'] ?? null, []);
        $langsList = \App\Models\SiteSetting::decodeJson($settings['langs_json'] ?? null, []);
    @endphp
    <section id="credentials" class="py-20 bg-sky-50/40 border-y border-sky-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12" data-aos="fade-up">
                <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['cred_eyebrow'] ?? '05 . Credentials & Community' }}</span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1">{{ $settings['cred_heading'] ?? 'Awards, Memberships & Languages' }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Certificates & Awards -->
                <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $settings['cred_certs_title'] ?? 'Certificates & Awards' }}</h3>
                    </div>
                    <ul class="space-y-4 text-sm text-slate-600">
                        @foreach($certsList as $cIdx => $cert)
                            <li class="{{ $cIdx > 0 ? 'pt-3 border-t border-slate-100' : '' }}">
                                <div class="font-bold text-slate-900">{{ $cert['title'] ?? '' }}</div>
                                @if(!empty($cert['meta']))
                                    <div class="text-xs text-sky-600 font-semibold">{{ $cert['meta'] }}</div>
                                @endif
                                @if(!empty($cert['description']))
                                    <p class="text-xs text-slate-500 mt-1">{{ $cert['description'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Organizations & Memberships -->
                <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $settings['cred_orgs_title'] ?? 'Organizations & Memberships' }}</h3>
                    </div>
                    <ul class="space-y-4 text-sm text-slate-600">
                        @foreach($orgsList as $oIdx => $org)
                            <li class="{{ $oIdx > 0 ? 'pt-3 border-t border-slate-100' : '' }}">
                                <div class="font-bold text-slate-900">{{ $org['title'] ?? '' }}</div>
                                @if(!empty($org['meta']))
                                    <div class="text-xs text-sky-600 font-semibold">{{ $org['meta'] }}</div>
                                @endif
                                @if(!empty($org['description']))
                                    <p class="text-xs text-slate-500 mt-1">{{ $org['description'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Languages & Personal Profile -->
                <div class="bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl p-6 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $settings['cred_lang_title'] ?? 'Languages & Personal Info' }}</h3>
                    </div>

                    <div class="space-y-4">
                        @foreach($langsList as $lang)
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-slate-800 mb-1">
                                    <span>{{ $lang['name'] ?? '' }}</span>
                                    <span class="text-sky-600">{{ $lang['level'] ?? '' }}</span>
                                </div>
                                <div class="w-full h-2 bg-sky-50 rounded-full overflow-hidden">
                                    <div class="h-full bg-sky-500 rounded-full" style="width: {{ (int)($lang['percent'] ?? 100) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span class="text-slate-400">{{ $settings['cred_dob_label'] ?? 'Date of Birth' }}</span>
                            <span class="font-semibold text-slate-800">{{ $settings['cred_dob_value'] ?? 'July 29, 2001' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">{{ $settings['cred_location_label'] ?? 'Location' }}</span>
                            <span class="font-semibold text-slate-800">{{ $profile->location ?? 'Mamora, Khartoum, Sudan' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">{{ $settings['cred_phone_label'] ?? 'Phone' }}</span>
                            <span class="font-semibold text-slate-800">{{ $profile->phone ?? '0110923027 / 0900935296' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 06. CONTACT SECTION ==================== -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <div class="bg-gradient-to-br from-sky-50 via-white to-sky-50/70 border-2 border-sky-200/80 rounded-3xl p-8 sm:p-12 text-center shadow-md shadow-sky-900/5" data-aos="fade-up">
                <span class="text-sky-600 text-xs font-bold tracking-widest uppercase">{{ $settings['contact_eyebrow'] ?? '06 . Get In Touch' }}</span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 mt-1 mb-3">{{ $settings['contact_heading'] ?? "Let's Build Something Great Together" }}</h2>
                <p class="text-slate-600 text-sm max-w-xl mx-auto mb-10">
                    {{ $settings['contact_subtitle'] ?? 'Available for full-stack software engineering, enterprise web/ERP architecture, offline desktop solutions, and data science / AI consulting.' }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-left">
                    <a href="mailto:{{ $profile->email ?? 'tahleelnazar168@gmail.com' }}" class="group p-5 bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl transition-all duration-300 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0l-7.5-4.615a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </div>
                        <div class="text-xs font-bold text-slate-900">{{ $settings['contact_email_label'] ?? 'Email' }}</div>
                        <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $profile->email ?? 'tahleelnazar168@gmail.com' }}</div>
                    </a>

                    <a href="tel:{{ $profile->phone ?? '0110923027' }}" class="group p-5 bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl transition-all duration-300 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </div>
                        <div class="text-xs font-bold text-slate-900">{{ $settings['contact_phone_label'] ?? 'Phone' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $profile->phone ?? '0110923027 · 0900935296' }}</div>
                    </a>

                    <a href="{{ $profile->linkedin_url ?? 'https://www.linkedin.com/in/tahleel-nazar-882972247' }}" target="_blank" rel="noopener noreferrer" class="group p-5 bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl transition-all duration-300 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0A66C2] flex items-center justify-center mb-3 group-hover:bg-[#0A66C2] group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </div>
                        <div class="text-xs font-bold text-slate-900">{{ $settings['contact_linkedin_label'] ?? 'LinkedIn' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $settings['contact_linkedin_sub'] ?? 'Connect Professionally' }}</div>
                    </a>

                    <a href="{{ $profile->youtube_url ?? 'https://www.youtube.com/@tahleel1003' }}" target="_blank" rel="noopener noreferrer" class="group p-5 bg-white border-2 border-sky-200/90 hover:border-sky-400 rounded-2xl transition-all duration-300 shadow-md shadow-sky-900/5 hover:shadow-xl hover:shadow-sky-500/10 hover:-translate-y-1 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-red-600 flex items-center justify-center mb-3 group-hover:bg-red-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </div>
                        <div class="text-xs font-bold text-slate-900">{{ $settings['contact_youtube_label'] ?? 'YouTube & Facebook' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $settings['contact_youtube_sub'] ?? '@tahleel1003' }}</div>
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ $profile->facebook_url ?? 'https://www.facebook.com/share/1Ck3ByTs1k/' }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-sky-700 hover:underline">
                        {{ $settings['contact_facebook_link'] ?? 'Facebook Profile →' }}
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('portfolio.download-cv') }}" class="text-xs font-semibold text-sky-700 hover:underline">
                        {{ $settings['contact_cv_link'] ?? 'Download Full PDF CV →' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

<script>
    // Filter helper for Experience and Projects
    function setupFilter(buttonSelector, cardSelector) {
        const buttons = document.querySelectorAll(buttonSelector);
        const cards = document.querySelectorAll(cardSelector);

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-filter');

                buttons.forEach(b => {
                    b.classList.remove('bg-sky-600', 'text-white', 'active');
                    b.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                });
                btn.classList.remove('bg-white', 'bg-slate-50', 'text-slate-600', 'border', 'border-slate-200');
                btn.classList.add('bg-sky-600', 'text-white', 'active');

                cards.forEach(card => {
                    const category = card.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });
    }

    setupFilter('.exp-filter-btn', '.exp-card');
    setupFilter('.proj-filter-btn', '.proj-card');

    // Gallery Carousel, Tabs, Video Switcher & Fullscreen Lightbox
    const carouselStates = {};

    function getSlidesForProject(projectId) {
        const carousel = document.getElementById(`carousel-${projectId}`);
        if (!carousel) return [];
        return Array.from(carousel.querySelectorAll('.slide img')).map(img => img.src);
    }

    function goToSlide(projectId, targetIndex) {
        const carousel = document.getElementById(`carousel-${projectId}`);
        if (!carousel) return;

        const track = carousel.querySelector('.slider-track');
        const slides = carousel.querySelectorAll('.slide');
        const totalSlides = slides.length;
        if (totalSlides === 0) return;

        let idx = targetIndex;
        if (idx >= totalSlides) idx = 0;
        else if (idx < 0) idx = totalSlides - 1;

        carouselStates[projectId] = { currentIndex: idx };
        track.style.transform = `translateX(-${idx * 100}%)`;

        const counter = document.getElementById(`counter-${projectId}`);
        if (counter) counter.textContent = `${idx + 1} / ${totalSlides}`;

        const thumbsContainer = document.getElementById(`thumbs-${projectId}`);
        if (thumbsContainer) {
            thumbsContainer.querySelectorAll('.thumb-btn').forEach((btn, i) => {
                if (i === idx) {
                    btn.classList.add('border-sky-500', 'ring-2', 'ring-sky-200', 'opacity-100');
                    btn.classList.remove('border-transparent', 'opacity-65');
                } else {
                    btn.classList.remove('border-sky-500', 'ring-2', 'ring-sky-200', 'opacity-100');
                    btn.classList.add('border-transparent', 'opacity-65');
                }
            });
        }
    }

    function moveSlide(projectId, direction) {
        const current = carouselStates[projectId]?.currentIndex ?? 0;
        goToSlide(projectId, current + direction);
    }

    function switchMediaTab(projectId, tab) {
        const imgPanel = document.getElementById(`panel-images-${projectId}`);
        const vidPanel = document.getElementById(`panel-videos-${projectId}`);
        const imgTab = document.getElementById(`tab-images-${projectId}`);
        const vidTab = document.getElementById(`tab-videos-${projectId}`);
        const counter = document.getElementById(`counter-${projectId}`);

        if (tab === 'images') {
            if (imgPanel) imgPanel.classList.remove('hidden');
            if (vidPanel) vidPanel.classList.add('hidden');
            if (counter) counter.classList.remove('hidden');
            if (imgTab) {
                imgTab.classList.add('bg-sky-600', 'text-white');
                imgTab.classList.remove('text-slate-600', 'hover:bg-sky-50');
            }
            if (vidTab) {
                vidTab.classList.remove('bg-sky-600', 'text-white');
                vidTab.classList.add('text-slate-600', 'hover:bg-sky-50');
            }
        } else {
            if (imgPanel) imgPanel.classList.add('hidden');
            if (vidPanel) vidPanel.classList.remove('hidden');
            if (counter) counter.classList.add('hidden');
            if (vidTab) {
                vidTab.classList.add('bg-sky-600', 'text-white');
                vidTab.classList.remove('text-slate-600', 'hover:bg-sky-50');
            }
            if (imgTab) {
                imgTab.classList.remove('bg-sky-600', 'text-white');
                imgTab.classList.add('text-slate-600', 'hover:bg-sky-50');
            }
        }
    }

    function switchProjectVideo(projectId, src, btn) {
        const player = document.getElementById(`video-player-${projectId}`);
        if (!player) return;
        player.src = src;
        player.play();

        document.querySelectorAll(`.video-pill-${projectId}`).forEach(p => {
            p.classList.remove('bg-sky-600', 'text-white', 'border-sky-600');
            p.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
        });
        btn.classList.add('bg-sky-600', 'text-white', 'border-sky-600');
        btn.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
    }

    // Fullscreen Lightbox Modal
    let lightboxState = { projectId: null, images: [], index: 0 };

    function openLightbox(projectId, startIndex = null) {
        const images = getSlidesForProject(projectId);
        if (!images.length) return;

        const idx = startIndex !== null ? startIndex : (carouselStates[projectId]?.currentIndex ?? 0);
        lightboxState = { projectId, images, index: idx };

        const modal = document.getElementById('gallery-lightbox');
        updateLightboxUI();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeLightbox() {
        const modal = document.getElementById('gallery-lightbox');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function moveLightbox(direction) {
        if (!lightboxState.images.length) return;
        lightboxState.index += direction;
        if (lightboxState.index >= lightboxState.images.length) lightboxState.index = 0;
        else if (lightboxState.index < 0) lightboxState.index = lightboxState.images.length - 1;
        updateLightboxUI();
    }

    function updateLightboxUI() {
        const img = document.getElementById('lightbox-img');
        const counter = document.getElementById('lightbox-counter');
        img.style.opacity = '0.35';
        img.src = lightboxState.images[lightboxState.index];
        setTimeout(() => { img.style.opacity = '1'; }, 80);
        counter.textContent = `${lightboxState.index + 1} / ${lightboxState.images.length}`;
    }

    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('gallery-lightbox');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') moveLightbox(1);
        if (e.key === 'ArrowLeft') moveLightbox(-1);
    });
</script>

<!-- Fullscreen Gallery Lightbox Modal -->
<div id="gallery-lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 backdrop-blur-md p-4 sm:p-8" onclick="if (event.target === this) closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 hover:bg-sky-600 text-white flex items-center justify-center text-lg font-bold transition-colors cursor-pointer" aria-label="Close">
        &times;
    </button>
    <div id="lightbox-counter" class="absolute top-6 left-6 text-xs font-mono font-bold text-white bg-white/10 border border-white/20 px-3 py-1.5 rounded-full">
        1 / 1
    </div>
    <button type="button" onclick="moveLightbox(-1)" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/15 hover:bg-sky-600 text-white flex items-center justify-center text-lg font-bold transition-colors cursor-pointer" aria-label="Previous">
        &larr;
    </button>
    <img id="lightbox-img" src="" class="max-h-[85vh] max-w-[90vw] rounded-2xl object-contain shadow-2xl transition-opacity duration-200 border border-white/10" alt="Fullscreen Preview">
    <button type="button" onclick="moveLightbox(1)" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/15 hover:bg-sky-600 text-white flex items-center justify-center text-lg font-bold transition-colors cursor-pointer" aria-label="Next">
        &rarr;
    </button>
</div>

@endsection
