<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Profile only if missing (never overwrite admin edits)
        if (Profile::count() === 0) {
            Profile::create([
                'full_name' => 'Tahleel Nazar Tagelsir Abbas',
                'badge_title' => 'FULL STACK SOFTWARE ENGINEER',
                'hero_title' => 'TAHLEEL NAZAR',
                'hero_subtitle' => 'Full Stack Software Engineer · Data Science & AI · University Teaching Assistant',
                'hero_bio' => 'Software Engineer with 5 years of experience in planning, analyzing, designing, developing, and deploying professional web, mobile, and desktop applications. Proven expertise in full-stack web development using modern frameworks, alongside a strong academic background and practical experience in Data Science, Data Mining, and Machine Learning fields. Driven to transform complex ideas into highly efficient, scalable, and user-centric applications.',
                'about_heading' => 'Academic Excellence & Engineering Craft',
                'about_text' => "Software Engineer with 5 years of experience in planning, analyzing, designing, developing, and deploying professional web, mobile, and desktop applications.\nGraduated with First Class Honours—ranking 1st in the Computer Science Department at Sudan University of Science and Technology—and currently serving as a Full-Stack Software Engineer and University Teaching Assistant.\nMy graduation project (Developing a Pharmacy System for Ordering and Delivering Medicines using Drone) was awarded Grade \"A\" and the College Scientific Innovation Award for integrating Flutter, Laravel, and autonomous Arduino/sensor-based hardware.\nMy expertise spans full-stack engineering (Laravel, PHP, Tailwind CSS, Alpine.js, Flutter, NativePHP/Electron.js), Requirements Engineering (BRD, SRS, UAT), and Data Science, Data Mining, and Deep Learning.",
                'profile_image' => 'images/portrait-hero.jpg',
                'hero_bg_image' => 'images/haloola.jpg',
                'email' => 'tahleelnazar168@gmail.com',
                'phone' => '0110923027 - 0900935296',
                'location' => 'Mamora, Khartoum, Sudan',
                'facebook_url' => 'https://www.facebook.com/share/1Ck3ByTs1k/',
                'linkedin_url' => 'https://www.linkedin.com/in/tahleel-nazar-882972247',
                'youtube_url' => 'https://www.youtube.com/@tahleel1003',
            ]);
        }

        // 2. Seed ALL 7 skill categories additively (never deletes user skills)
        $skills = [
            // Programming Languages
            ['name' => 'PHP', 'category' => 'languages', 'sort_order' => 1],
            ['name' => 'Python', 'category' => 'languages', 'sort_order' => 2],
            ['name' => 'JavaScript', 'category' => 'languages', 'sort_order' => 3],
            ['name' => 'Dart', 'category' => 'languages', 'sort_order' => 4],
            ['name' => 'Java', 'category' => 'languages', 'sort_order' => 5],
            ['name' => 'SQL', 'category' => 'languages', 'sort_order' => 6],

            // Frontend & Mobile
            ['name' => 'Tailwind CSS', 'category' => 'frontend', 'sort_order' => 1],
            ['name' => 'Alpine.js', 'category' => 'frontend', 'sort_order' => 2],
            ['name' => 'Bootstrap', 'category' => 'frontend', 'sort_order' => 3],
            ['name' => 'HTML5', 'category' => 'frontend', 'sort_order' => 4],
            ['name' => 'CSS3', 'category' => 'frontend', 'sort_order' => 5],
            ['name' => 'Flutter', 'category' => 'frontend', 'sort_order' => 6],

            // Backend & Desktop
            ['name' => 'Laravel', 'category' => 'backend', 'sort_order' => 1],
            ['name' => 'RESTful APIs', 'category' => 'backend', 'sort_order' => 2],
            ['name' => 'NativePHP', 'category' => 'backend', 'sort_order' => 3],
            ['name' => 'MVC Architecture', 'category' => 'backend', 'sort_order' => 4],
            ['name' => 'Electron.js', 'category' => 'backend', 'sort_order' => 5],

            // Databases & Storage
            ['name' => 'MySQL', 'category' => 'databases', 'sort_order' => 1],
            ['name' => 'SQLite', 'category' => 'databases', 'sort_order' => 2],
            ['name' => 'Firebase', 'category' => 'databases', 'sort_order' => 3],

            // Data Science & AI
            ['name' => 'Machine Learning', 'category' => 'datascience', 'sort_order' => 1],
            ['name' => 'Deep Learning', 'category' => 'datascience', 'sort_order' => 2],
            ['name' => 'Data Mining', 'category' => 'datascience', 'sort_order' => 3],

            // Quality & Product Delivery
            ['name' => 'Requirements Engineering (BRD, SRS)', 'category' => 'delivery', 'sort_order' => 1],
            ['name' => 'User Acceptance Testing (UAT)', 'category' => 'delivery', 'sort_order' => 2],
            ['name' => 'Quality Assurance (QA)', 'category' => 'delivery', 'sort_order' => 3],
            ['name' => 'Agile', 'category' => 'delivery', 'sort_order' => 4],

            // Tools & Platforms
            ['name' => 'Git', 'category' => 'tools', 'sort_order' => 1],
            ['name' => 'GitHub', 'category' => 'tools', 'sort_order' => 2],
            ['name' => 'VS Code', 'category' => 'tools', 'sort_order' => 3],
            ['name' => 'Antigravity', 'category' => 'tools', 'sort_order' => 4],
            ['name' => 'Railway', 'category' => 'tools', 'sort_order' => 5],
            ['name' => 'WHM & cPanel', 'category' => 'tools', 'sort_order' => 6],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['name' => $skill['name'], 'category' => $skill['category']],
                ['sort_order' => $skill['sort_order']]
            );
        }

        // 3. Seed ALL 8 CV experiences additively
        $experiences = [
            [
                'role' => 'Full-Stack Software Engineer',
                'organization' => 'Al Fajr College | ICT Department',
                'period' => 'October 2026 – Present',
                'responsibilities' => "Currently optimizing and enhancing the college website to improve performance, user experience, and global visibility.\nImproving SEO, mobile responsiveness, and content structure to boost international ranking.\nManaging WHM and all cPanel accounts, backups.\nLed the end-to-end lifecycle of the Faculty and Researchers Portal (https://staff.fajr.edu.sd), taking it from initial ideation, planning, and requirements analysis to full-stack development, deployment, and launch.\nArchitected and implemented both frontend and backend workflows, ensuring responsive UI/UX, bilingual support, and reliable institutional data management.\nDelivered hands-on onboarding and training sessions for faculty members and researchers to drive adoption and smooth usage.\nAdministered portal maintenance and search engine indexing to support visibility and ongoing operational stability.",
                'is_current' => true,
                'sort_order' => 1,
            ],
            [
                'role' => 'Teaching Assistant',
                'organization' => 'Information Technology Department | Ibn Khaldoon College',
                'period' => 'November 2026 – Present',
                'responsibilities' => "Instructed and supervised undergraduate students during practical IT laboratory sessions, guiding them through hands-on exercises and technical troubleshooting.\nAssisted students in applying theoretical concepts to practical coursework, evaluating lab assignments, and providing constructive feedback.",
                'is_current' => true,
                'sort_order' => 2,
            ],
            [
                'role' => 'Full-Stack Developer',
                'organization' => 'Smart Solution Company',
                'period' => 'July 2026',
                'responsibilities' => "Conducted discovery meetings with clients to gather business requirements.\nAnalyzed business requirements and created BRDs (Business Requirements Documents) for projects.\nPerformed data analysis to extract insights and support data-driven decisions.\nLocalized the company website to support multiple languages to reach a wider audience.\nImplemented security-related tasks to improve application safety and protect user data.\nEnhanced and optimized UI/UX interfaces to improve user experience and accessibility.\nConducted UAT and user onboarding sessions, ensuring feature stability and formal client acceptance.\nDeveloped and maintained both frontend and backend features for client projects.",
                'is_current' => false,
                'sort_order' => 3,
            ],
            [
                'role' => 'Full-Stack Web Developer (Freelance)',
                'organization' => 'Self-Employed',
                'period' => '2023 – Present',
                'responsibilities' => "Developed and deployed custom web applications using Laravel, MySQL, and Tailwind CSS, managing the full SDLC from client requirements to production.\nConverted Laravel web applications into cross-platform desktop applications using Electron.js and NativePHP, delivering standalone (.exe) executables optimized for 100% offline functionality.\nLed the end-to-end project lifecycle ensuring on-time delivery.",
                'is_current' => true,
                'sort_order' => 4,
            ],
            [
                'role' => 'Teaching Assistant – Computer Science and Information Technology College',
                'organization' => 'Sudan University of Science and Technology',
                'period' => '2025 – Present',
                'responsibilities' => "Instruct and supervise computer science lab sessions and evaluate undergraduate coursework.\nMentor students through hands-on projects and continuous technical follow-ups, enhancing their practical programming and skills.",
                'is_current' => true,
                'sort_order' => 5,
            ],
            [
                'role' => 'Educational Content Creator',
                'organization' => 'YouTube (@tahleel1003)',
                'period' => '2025 – Present',
                'responsibilities' => "Produced a comprehensive, hands-on Data Mining tutorial playlist, explaining theoretical Data Mining concepts and their practical implementation (Python-based).\nFostered active engagement within the online student community, addressing technical queries and clarifying core data mining concepts, achieving 100% positive feedback from students.",
                'is_current' => true,
                'sort_order' => 6,
            ],
            [
                'role' => 'Core Team Member',
                'organization' => 'Google Developer Student Clubs (GDSC - OIU)',
                'period' => '2023 – 2024',
                'responsibilities' => "Led content strategy and planned for 10+ tech events, courses & conferences.",
                'is_current' => false,
                'sort_order' => 7,
            ],
            [
                'role' => 'Student Academic Coordinator',
                'organization' => 'Computer Science Department | SUST',
                'period' => '2019 – 2023',
                'responsibilities' => "Appointed by Head of Department to coordinate academic operations for 50+ CS undergraduates across 8 core courses per semester, serving as official liaison between faculty and student body.\nCentralized and digitized lecture material distribution via (WhatsApp / Telegram channels), establishing a structured repository that improved resource accessibility by 90% and reduced faculty workload.",
                'is_current' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::firstOrCreate(
                ['role' => $exp['role'], 'organization' => $exp['organization']],
                [
                    'period' => $exp['period'],
                    'responsibilities' => $exp['responsibilities'],
                    'is_current' => $exp['is_current'],
                    'sort_order' => $exp['sort_order'],
                ]
            );
        }

        // 4. Seed ALL 10 CV projects additively (never deletes user projects)
        $projects = [
            [
                'title' => 'Faculty & Researchers Portal — Al Fajr College',
                'tech_stack' => 'Laravel, PHP 8.5, MySQL, Tailwind CSS, Vanilla JavaScript, RESTful APIs, SEO',
                'description' => "Institutional Web Platform (November 2026) — https://staff.fajr.edu.sd\nAdministrative Portal: Centralized dashboard for managing user accounts, academic programs, system settings, and role-based permissions.\nFaculty Self-Service Portal: Dedicated dashboard enabling faculty members to create, manage, and update academic profiles, qualifications, research interests, and publications.\nPublic Visitors Portal: Public-facing portal allowing visitors to browse and explore faculty profiles, qualifications, specializations, and publications.\nAcademic Data Management: Interconnected modules for academic departments, programs, faculty members, researchers, and research outputs.\nAccess Control & Verification: Role-based permissions and academic data approval workflows.\nBilingual & Responsive UI/UX: Arabic and English interfaces optimized for desktop, tablet, and mobile devices.",
                'image' => '',
            ],
            [
                'title' => 'Smart School ERP Suite',
                'tech_stack' => 'Laravel, PHP 8+, MySQL, Tailwind CSS, Alpine.js',
                'description' => "Lead Full-Stack Engineer (September 2026) — https://fath-school.online/\nEnd-to-End Delivery & Architecture: Led full lifecycle from discovery sessions and BRD authoring to a scalable Multi-Tenant / Multi-Branch ERP spanning K–12 stages across local and international branches.\nTenant Isolation & Granular Security: Strict data isolation per branch with Granular RBAC powering dedicated portals for General Management, Branch Directors, Registrars, Accountants, HR, Academic Supervisors, Teachers, and Students.\nFull-Stack Engineering: Complete backend business logic and high-performance database schemas with reactive Alpine.js & Tailwind CSS components.\nDynamic Branding & Responsive UI/UX: Multi-brand theming engine (custom logos, color palettes) alongside native Dark & Night modes.",
                'image' => '',
            ],
            [
                'title' => 'Smart Library Management Platform',
                'tech_stack' => 'Laravel, PHP 8+, MySQL, Tailwind CSS, Alpine.js, RESTful APIs',
                'description' => "Full-Stack Software Engineer (2026)\nRequirements Elicitation & BRD: Co-authored Business Requirements Document (BRD) with Project Manager to define system scope and specifications.\nBackend & RESTful API Engineering: Engineered complete backend logic and relational schemas, exposing structured RESTful APIs.\nDual-Interface Development: Admin Management Portal (library structure, multi-level categories, book inventories) + API-Driven User Portal (catalog browsing, personal libraries, community reviews).\nResponsive UI/UX & Acceptance Testing: Responsive across all viewports and executed UAT for formal client sign-off.",
                'image' => '',
            ],
            [
                'title' => 'Hybrid CNN-BiLSTM Architecture for Financial Sentiment Analysis',
                'tech_stack' => 'Python, Deep Learning, CNN, BiLSTM, NLP',
                'description' => "Deep Learning Project (Feb 2026)\nArchitected hybrid CNN-BiLSTM model to analyze stock market sentiments across 4.3k financial texts in the data-stock dataset.\nCombined convolutional and recurrent networks to optimize classification accuracy, achieving 91.18% validation accuracy.",
                'image' => '',
            ],
            [
                'title' => 'Dengue Diagnosis using CBC in Pregnant Women via CNN',
                'tech_stack' => 'Python, CNN, Deep Learning, Feature Importance, Clinical Data',
                'description' => "Medical AI Research — Gezira, Sudan (2025)\nDesigned and developed a Convolutional Neural Network (CNN) architecture for binary classification between Dengue-positive and Dengue-negative pregnant women using Complete Blood Count (CBC) data.\nConducted feature importance analysis to identify and rank the most critical CBC parameters influencing Dengue fever progression.\nPreprocessed and optimized clinical datasets, contributing to enhanced early-stage diagnostic assistance and data-driven medical insights.",
                'image' => '',
            ],
            [
                'title' => 'Integrated Medical Laboratory System',
                'tech_stack' => 'Laravel, Electron.js, NativePHP, MySQL, SQLite, Tailwind CSS',
                'description' => "Web & Offline Desktop Platform (2024 – 2025)\nBuilt a comprehensive management system to streamline patient records, automate laboratory test archival, and optimize administrative workflows.\nDelivered triple-mode platform: 100% Offline Desktop App (.exe), Offline Web App using local server, and Cloud Web App.\nFeatures Secure Patient Database with authentication, Instant A4 Result Printing, Analytics Dashboard for daily/weekly/monthly reports, and Modern UI/UX.",
                'image' => '',
            ],
            [
                'title' => 'Pharmacy System for Ordering & Delivering Medicines using Drone',
                'tech_stack' => 'Flutter, Laravel, MySQL, Arduino, GSM, Ultrasonic, PIR, LDR',
                'description' => "Graduation Project — Grade \"A\" & Scientific Innovation Award (2023)\nLed a cross-functional team of 3 students to architect and deploy a hybrid HealthTech platform integrating a Flutter mobile app for patients and a Laravel/MySQL web portal for pharmacists and Admin.\nDeveloped an autonomous drone navigation module using Arduino + GSM + LDR + PIR + Ultrasonic sensors with point-to-point delivery, obstacle avoidance, and auto-landing.\nAwarded Grade \"A\" and the College Scientific Innovation Award.",
                'image' => '',
            ],
            [
                'title' => 'Expert System to Distinguish Between Insects and Spiders',
                'tech_stack' => 'Python, Expert Systems, Desktop GUI',
                'description' => "Python Knowledge-Based GUI (2020)\nBuilt a modern GUI using Python enabling non-technical users to select morphological features and receive real-time classification between insects and spiders.",
                'image' => '',
            ],
            [
                'title' => 'Students Result System',
                'tech_stack' => 'Java, RBAC, CRUD',
                'description' => "Desktop Academic Records Application (2019)\nDeveloped using Java with role-based access control for admins and students, implementing CRUD operations for academic records.\nAdmin Module: Add/update/delete students, manage courses, and publish grades with automated pass/fail status calculation.\nStudent Portal: Secure login via ID and name displaying real-time results, subject-wise grades, and overall academic status.",
                'image' => '',
            ],
            [
                'title' => 'Hashtag Restaurant Website',
                'tech_stack' => 'HTML5, CSS3, JavaScript',
                'description' => "Front-End Web Project (2018)\nDesigned and developed restaurant website showcasing services, digital menu, and location details.\nImplemented responsive design ensuring cross-browser compatibility and interactive UI components (image gallery, animated menu sections, contact form).",
                'image' => '',
            ],
        ];

        foreach ($projects as $proj) {
            Project::firstOrCreate(
                ['title' => $proj['title']],
                [
                    'tech_stack' => $proj['tech_stack'],
                    'description' => $proj['description'],
                    'image' => $proj['image'],
                ]
            );
        }
    }
}
