<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas' }}</title>
    <style>
        @page {
            margin: 1.1cm 1.4cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 10px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        h1 {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 3px 0;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .subtitle {
            font-size: 11.5px;
            font-weight: bold;
            color: #0284c7;
            margin: 0 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .contact-info {
            font-size: 9.5px;
            color: #475569;
            margin-bottom: 10px;
            border-bottom: 2px solid #bae6fd;
            padding-bottom: 8px;
        }
        .contact-item {
            display: inline-block;
            margin-right: 8px;
        }
        .contact-item a {
            color: #0284c7;
            text-decoration: none;
        }
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #0c4a6e;
            background-color: #f0f9ff;
            padding: 4px 8px;
            margin-top: 12px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #0284c7;
        }
        .summary-text {
            text-align: justify;
            margin-bottom: 8px;
        }
        .item-block {
            margin-bottom: 7px;
            page-break-inside: avoid;
        }
        .item-header {
            font-weight: bold;
            color: #0f172a;
            font-size: 10.2px;
        }
        .item-sub {
            font-style: italic;
            color: #475569;
            margin-bottom: 3px;
            font-size: 9.5px;
        }
        .item-sub span {
            float: right;
            font-style: normal;
            font-weight: bold;
            color: #0284c7;
        }
        .item-link {
            font-size: 9px;
            color: #0284c7;
            margin-bottom: 2px;
        }
        .item-list {
            margin: 0;
            padding-left: 14px;
            margin-bottom: 4px;
        }
        .item-list li {
            margin-bottom: 1.5px;
            text-align: justify;
        }
        .skills-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .skills-table td {
            padding: 2.5px 5px;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .skills-label {
            font-weight: bold;
            width: 28%;
            color: #0f172a;
        }
        .skills-value {
            width: 72%;
            color: #334155;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    @php
        $settings = $settings ?? \App\Models\SiteSetting::allAsMap();
        $eduItems = \App\Models\SiteSetting::decodeJson($settings['edu_items_json'] ?? null, []);
        $certs = \App\Models\SiteSetting::decodeJson($settings['certs_json'] ?? null, []);
        $orgs = \App\Models\SiteSetting::decodeJson($settings['orgs_json'] ?? null, []);
        $langs = \App\Models\SiteSetting::decodeJson($settings['langs_json'] ?? null, []);

        $defaultSkillRows = [
            'languages' => ['label' => $settings['skill_cat_languages'] ?? 'Programming Languages', 'items' => 'PHP, Python, JavaScript, Dart, Java, SQL'],
            'frontend' => ['label' => $settings['skill_cat_frontend'] ?? 'Frontend & Mobile', 'items' => 'Tailwind CSS, Alpine.js, Bootstrap, HTML5, CSS3, Flutter'],
            'backend' => ['label' => $settings['skill_cat_backend'] ?? 'Backend & Desktop', 'items' => 'Laravel, RESTful APIs, NativePHP, MVC Architecture, Electron.js'],
            'databases' => ['label' => $settings['skill_cat_databases'] ?? 'Databases & Storage', 'items' => 'MySQL, SQLite, Firebase'],
            'datascience' => ['label' => $settings['skill_cat_datascience'] ?? 'Data Science & AI', 'items' => 'Machine Learning, Deep Learning, Data Mining'],
            'delivery' => ['label' => $settings['skill_cat_delivery'] ?? 'Quality & Product Delivery', 'items' => 'Requirements Engineering (BRD, SRS), User Acceptance Testing (UAT), Quality Assurance (QA), Agile'],
            'tools' => ['label' => $settings['skill_cat_tools'] ?? 'Tools & Platforms', 'items' => 'Git, GitHub, VS Code, Antigravity, Railway, WHM & cPanel'],
        ];

        $defaultExperiences = [
            [
                'role' => 'Full-Stack Software Engineer',
                'organization' => 'Al Fajr College | ICT Department',
                'period' => 'October 2026 – Present',
                'bullets' => [
                    'Currently optimizing and enhancing the college website to improve performance, user experience, and global visibility.',
                    'Improving SEO, mobile responsiveness, and content structure to boost international ranking.',
                    'Managing WHM and all cPanel accounts, backups.',
                    'Led the end-to-end lifecycle of the Faculty and Researchers Portal (https://staff.fajr.edu.sd), from ideation and requirements analysis to full-stack development, deployment, and launch.',
                    'Architected and implemented frontend and backend workflows with responsive UI/UX, bilingual support, and reliable institutional data management.',
                    'Delivered hands-on onboarding and training sessions for faculty members and researchers.',
                    'Administered portal maintenance and search engine indexing for ongoing operational stability.',
                ],
            ],
            [
                'role' => 'Teaching Assistant',
                'organization' => 'Information Technology Department | Ibn Khaldoon College',
                'period' => 'November 2026 – Present',
                'bullets' => [
                    'Instructed and supervised undergraduate students during practical IT laboratory sessions, guiding them through hands-on exercises and technical troubleshooting.',
                    'Assisted students in applying theoretical concepts to practical coursework, evaluating lab assignments, and providing constructive feedback.',
                ],
            ],
            [
                'role' => 'Full-Stack Developer',
                'organization' => 'Smart Solution Company',
                'period' => 'July 2026',
                'bullets' => [
                    'Conducted discovery meetings with clients to gather business requirements and created BRDs.',
                    'Performed data analysis to extract insights and support data-driven decisions.',
                    'Localized the company website to support multiple languages and reach a wider audience.',
                    'Implemented security-related tasks, UI/UX enhancements, and accessibility improvements.',
                    'Conducted UAT and user onboarding sessions, ensuring feature stability and formal client acceptance.',
                    'Developed and maintained both frontend and backend features for client projects.',
                ],
            ],
            [
                'role' => 'Full-Stack Web Developer (Freelance)',
                'organization' => 'Self-Employed',
                'period' => '2023 – Present',
                'bullets' => [
                    'Developed and deployed custom web applications using Laravel, MySQL, and Tailwind CSS, managing the full SDLC.',
                    'Converted Laravel web applications into cross-platform desktop applications using Electron.js and NativePHP, delivering standalone (.exe) executables optimized for 100% offline functionality.',
                    'Led the end-to-end project lifecycle ensuring on-time delivery.',
                ],
            ],
            [
                'role' => 'Teaching Assistant – Computer Science and Information Technology College',
                'organization' => 'Sudan University of Science and Technology',
                'period' => '2025 – Present',
                'bullets' => [
                    'Instruct and supervise computer science lab sessions and evaluate undergraduate coursework.',
                    'Mentor students through hands-on projects and continuous technical follow-ups.',
                ],
            ],
            [
                'role' => 'Educational Content Creator',
                'organization' => 'YouTube (@tahleel1003)',
                'period' => '2025 – Present',
                'bullets' => [
                    'Produced a comprehensive, hands-on Data Mining tutorial playlist explaining theory and Python implementation.',
                    'Fostered active engagement within the online student community, achieving 100% positive feedback.',
                ],
            ],
            [
                'role' => 'Core Team Member',
                'organization' => 'Google Developer Student Clubs (GDSC - OIU)',
                'period' => '2023 – 2024',
                'bullets' => [
                    'Led content strategy and planned 10+ tech events, courses & conferences.',
                ],
            ],
            [
                'role' => 'Student Academic Coordinator',
                'organization' => 'Computer Science Department | SUST',
                'period' => '2019 – 2023',
                'bullets' => [
                    'Coordinated academic operations for 50+ CS undergraduates across 8 core courses per semester as official liaison between faculty and students.',
                    'Centralized and digitized lecture material distribution via WhatsApp/Telegram channels, improving resource accessibility by 90%.',
                ],
            ],
        ];

        $defaultProjects = [
            [
                'title' => 'Faculty & Researchers Portal | Al Fajr College',
                'period' => 'November 2026',
                'link' => 'https://staff.fajr.edu.sd',
                'tech' => 'Laravel, PHP 8.5, MySQL, Tailwind CSS, Vanilla JavaScript, RESTful APIs, SEO',
                'bullets' => [
                    'Built Administrative, Faculty Self-Service, and Public Visitors portals with interconnected academic department, program, and research modules.',
                    'Implemented role-based permissions, academic data approval workflows, and bilingual (Arabic/English) responsive UI/UX.',
                ],
            ],
            [
                'title' => 'Smart School ERP Suite | Lead Full-Stack Engineer',
                'period' => 'September 2026',
                'link' => 'https://fath-school.online/',
                'tech' => 'Laravel, PHP 8+, MySQL, Tailwind CSS, Alpine.js',
                'bullets' => [
                    'Architected a scalable Multi-Tenant / Multi-Branch K–12 ERP with strict branch data isolation and Granular RBAC for 8 institutional roles.',
                    'Delivered a dynamic multi-brand theming engine (custom logos, color palettes) alongside native Dark & Night modes.',
                ],
            ],
            [
                'title' => 'Smart Library Management Platform',
                'period' => '2026',
                'link' => null,
                'tech' => 'Laravel, PHP 8+, MySQL, Tailwind CSS, Alpine.js, RESTful APIs',
                'bullets' => [
                    'Co-authored BRD and engineered backend logic with structured RESTful APIs separating Admin Management and User portals.',
                    'Executed UAT to secure formal client approval and sign-off.',
                ],
            ],
            [
                'title' => 'Hybrid CNN-BiLSTM Architecture for Financial Sentiment Analysis',
                'period' => 'Feb 2026',
                'link' => null,
                'tech' => 'Python, Deep Learning, CNN, BiLSTM, NLP',
                'bullets' => [
                    'Architected hybrid CNN-BiLSTM model to analyze 4.3k financial texts, achieving 91.18% validation accuracy.',
                ],
            ],
            [
                'title' => 'Dengue Diagnosis using CBC in Pregnant Women via CNN | Gezira, Sudan',
                'period' => '2025',
                'link' => null,
                'tech' => 'Python, CNN, Deep Learning, Clinical Data',
                'bullets' => [
                    'Developed CNN binary classification model on CBC clinical data and performed feature importance analysis for early-stage diagnostic insights.',
                ],
            ],
            [
                'title' => 'Integrated Medical Laboratory System',
                'period' => '2024 – 2025',
                'link' => null,
                'tech' => 'Laravel, Electron.js, NativePHP, MySQL, SQLite, Tailwind CSS',
                'bullets' => [
                    'Delivered triple-mode platform: 100% offline desktop app (.exe), offline local-server web app, and cloud web app with instant A4 result printing and analytics dashboard.',
                ],
            ],
            [
                'title' => 'Pharmacy System for Ordering & Delivering Medicines using Drone (Graduation Project)',
                'period' => '2023',
                'link' => null,
                'tech' => 'Flutter, Laravel, MySQL, Arduino, GSM, LDR, PIR, Ultrasonic Sensors',
                'bullets' => [
                    'Led a team of 3 to build a Flutter patient app, Laravel/MySQL pharmacy portal, and autonomous drone navigation module. Awarded Grade "A" and College Scientific Innovation Award.',
                ],
            ],
            [
                'title' => 'Expert System to Distinguish Between Insects and Spiders',
                'period' => '2020',
                'link' => null,
                'tech' => 'Python, Expert Systems, GUI',
                'bullets' => [
                    'Built modern Python GUI enabling real-time classification based on selected features.',
                ],
            ],
            [
                'title' => 'Students Result System',
                'period' => '2019',
                'link' => null,
                'tech' => 'Java, RBAC, CRUD',
                'bullets' => [
                    'Developed Admin Module and Student Portal with automated pass/fail status calculation and real-time grades display.',
                ],
            ],
            [
                'title' => 'Hashtag Restaurant Website',
                'period' => '2018',
                'link' => null,
                'tech' => 'HTML5, CSS3, JavaScript',
                'bullets' => [
                    'Designed responsive restaurant website featuring image gallery, animated digital menu, services, and contact form.',
                ],
            ],
        ];
    @endphp

    <!-- Name & Header -->
    <h1>{{ $profile->full_name ?: 'Tahleel Nazar Tagelsir Abbas' }}</h1>
    <div class="subtitle">{{ $profile->badge_title ?: 'Full Stack Software Engineer' }}</div>

    <!-- Contact Info -->
    <div class="contact-info">
        <div class="contact-item">{{ $profile->location ?: 'Mamora, Khartoum, Sudan' }}</div>
        <div class="contact-item">|</div>
        <div class="contact-item">Phone: {{ $profile->phone ?: '0110923027 - 0900935296' }}</div>
        <div class="contact-item">|</div>
        <div class="contact-item">Email: <a href="mailto:{{ $profile->email ?: 'tahleelnazar168@gmail.com' }}">{{ $profile->email ?: 'tahleelnazar168@gmail.com' }}</a></div>
        <div class="contact-item">|</div>
        <div class="contact-item">Born: {{ $settings['cred_dob_value'] ?? 'July 29, 2001' }}</div>
        <br>
        <div class="contact-item" style="margin-top: 3px;">LinkedIn: <a href="{{ $profile->linkedin_url ?: 'https://www.linkedin.com/in/tahleel-nazar-882972247' }}">{{ $profile->linkedin_url ?: 'https://www.linkedin.com/in/tahleel-nazar-882972247' }}</a></div>
        <div class="contact-item">|</div>
        <div class="contact-item">Facebook: <a href="{{ $profile->facebook_url ?: 'https://www.facebook.com/share/1Ck3ByTs1k/' }}">{{ $profile->facebook_url ?: 'https://www.facebook.com/share/1Ck3ByTs1k/' }}</a></div>
        <div class="contact-item">|</div>
        <div class="contact-item">YouTube: <a href="{{ $profile->youtube_url ?: 'https://www.youtube.com/@tahleel1003' }}">{{ $profile->youtube_url ?: 'https://www.youtube.com/@tahleel1003' }}</a></div>
    </div>

    <!-- Professional Summary -->
    <div class="section-title">Professional Summary</div>
    <div class="summary-text">
        {{ $profile->hero_bio ?: 'Software Engineer with 5 years of experience in planning, analyzing, designing, developing, and deploying professional web, mobile, and desktop applications. Proven expertise in full-stack web development using modern frameworks, alongside a strong academic background and practical experience in Data Science, Data Mining, and Machine Learning fields. Driven to transform complex ideas into highly efficient, scalable, and user-centric applications.' }}
    </div>

    <!-- Education -->
    <div class="section-title">Education</div>
    <div class="item-block">
        <div class="item-header">{{ $settings['edu_degree'] ?? 'Bachelor of Science (Honours) in Computer Science' }}</div>
        <div class="item-sub">{{ $settings['edu_university'] ?? 'Sudan University of Science and Technology (SUST)' }} <span>{{ $settings['edu_period'] ?? 'Oct 2017 – Mar 2023' }}</span></div>
        <div class="clear"></div>
        <ul class="item-list">
            @forelse($eduItems as $edu)
                <li><strong>{{ $edu['title'] ?? '' }}:</strong> {{ $edu['subtitle'] ?? '' }}</li>
            @empty
                <li><strong>Classification:</strong> Graduated with First Class Honours (Ranked 1st in Computer Science Department).</li>
                <li><strong>GPA:</strong> 3.21 / 4.0.</li>
                <li><strong>College Honours List:</strong> 6 consecutive years (2017 &ndash; 2023).</li>
            @endforelse
        </ul>
    </div>

    <!-- Technical Skills (All 7 Categories) -->
    <div class="section-title">Technical Skills</div>
    <table class="skills-table">
        @foreach($defaultSkillRows as $catKey => $meta)
            @php
                $dbItems = isset($skills[$catKey]) && $skills[$catKey]->count()
                    ? $skills[$catKey]->pluck('name')->implode(', ')
                    : $meta['items'];
            @endphp
            <tr>
                <td class="skills-label">{{ $meta['label'] }}:</td>
                <td class="skills-value">{{ $dbItems }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Work Experience & Volunteering -->
    <div class="section-title">Work Experience &amp; Volunteering</div>
    @if(isset($experiences) && $experiences->count())
        @foreach($experiences as $exp)
            <div class="item-block">
                <div class="item-header">{{ $exp->role }}</div>
                <div class="item-sub">{{ $exp->organization ?? '' }} <span>{{ $exp->period }}</span></div>
                <div class="clear"></div>
                @if(!empty($exp->responsibilities_array))
                    <ul class="item-list">
                        @foreach($exp->responsibilities_array as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    @else
        @foreach($defaultExperiences as $exp)
            <div class="item-block">
                <div class="item-header">{{ $exp['role'] }}</div>
                <div class="item-sub">{{ $exp['organization'] }} <span>{{ $exp['period'] }}</span></div>
                <div class="clear"></div>
                <ul class="item-list">
                    @foreach($exp['bullets'] as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif

    <!-- Personal & Featured Projects -->
    <div class="section-title">Personal &amp; Featured Projects</div>
    @if(isset($projects) && $projects->count())
        @foreach($projects as $p)
            <div class="item-block">
                <div class="item-header">{{ $p->title }}</div>
                <div class="item-sub">Tech Stack: {{ $p->tech_stack }}</div>
                <div class="clear"></div>
                <ul class="item-list">
                    @foreach(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $p->description)))) as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @else
        @foreach($defaultProjects as $proj)
            <div class="item-block">
                <div class="item-header">{{ $proj['title'] }}</div>
                <div class="item-sub">Tech Stack: {{ $proj['tech'] }} <span>{{ $proj['period'] }}</span></div>
                <div class="clear"></div>
                @if(!empty($proj['link']))
                    <div class="item-link">Link: <a href="{{ $proj['link'] }}" style="color:#0284c7;text-decoration:none;">{{ $proj['link'] }}</a></div>
                @endif
                <ul class="item-list">
                    @foreach($proj['bullets'] as $b)
                        <li>{{ $b }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif

    <!-- Certificates & Awards -->
    <div class="section-title">Certificates &amp; Awards</div>
    <ul class="item-list">
        @forelse($certs as $cert)
            <li>
                <strong>{{ $cert['title'] ?? '' }}</strong>
                @if(!empty($cert['meta'])) | {{ $cert['meta'] }} @endif
                @if(!empty($cert['description'])): {{ $cert['description'] }} @endif
            </li>
        @empty
            <li><strong>Academic Excellence Award</strong> | Faculty of Computer Science, SUST | 2017 &ndash; 2023: Recipient of 4 Certificates of Appreciation for sustained top academic performance.</li>
            <li><strong>Flutter Development Course Certificate</strong> | May 2022: Issued by Google Developer Student Clubs (GDSC).</li>
        @endforelse
    </ul>

    <!-- Organizations & Memberships -->
    <div class="section-title">Organizations &amp; Memberships</div>
    <ul class="item-list">
        @forelse($orgs as $org)
            <li>
                <strong>{{ $org['title'] ?? '' }}</strong>
                @if(!empty($org['meta'])) ({{ $org['meta'] }}) @endif
                @if(!empty($org['description'])): {{ $org['description'] }} @endif
            </li>
        @empty
            <li><strong>Institute of Electrical and Electronics Engineers (IEEE):</strong> Active member; attended workshops, technical sessions, and the IEEE SSYP 2022 conference.</li>
            <li><strong>Google Developer Student Clubs (GDSC - OIU):</strong> Core Team Member (2023).</li>
        @endforelse
    </ul>

    <!-- Languages -->
    <div class="section-title">Languages</div>
    <ul class="item-list">
        @forelse($langs as $lang)
            <li><strong>{{ $lang['name'] ?? '' }}:</strong> {{ $lang['level'] ?? '' }}</li>
        @empty
            <li><strong>Arabic:</strong> Native.</li>
            <li><strong>English:</strong> Professional Working Proficiency.</li>
        @endforelse
    </ul>

</body>
</html>
