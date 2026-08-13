<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Profile
        if (Profile::count() === 0) {
            Profile::create([
                'full_name' => 'Tahleel Nazar Tagelsir Abbas',
                'badge_title' => 'FULL STACK DEVELOPER',
                'hero_title' => 'TAHLEEL NAZAR',
                'hero_subtitle' => 'SOFTWARE ENGINEER',
                'hero_bio' => 'Full-Stack Software Engineer specializing in building intelligent systems and integrated web solutions. I bridge the gap between robust backend architectures and clean, responsive user interfaces.',
                'about_heading' => 'Academic & Professional Background',
                'about_text' => "I am a Computer Science graduate with First Class Honours—ranking 1st in the department at Sudan University of Science and Technology—and currently serving as a University Teaching Assistant.\nNotably, my graduation project (Developing a Pharmacy System for Ordering and Delivering Medicines using Drone) was honored with the Scientific Innovation Award for its cutting-edge integration of software and hardware.\nWith over 5 years of professional experience spanning freelance full-stack development, web solutions, and standalone desktop environments, I bridge the gap between heavy-duty backends and modern interfaces.\nMy expertise extends into Data Science, Deep Learning, and Data Mining, allowing me to build intelligent, data-driven Models.",
                'profile_image' => 'images/haloo_pic.jpg',
                'hero_bg_image' => 'images/haloola.jpg',
                'email' => 'tahleelnazar168@gmail.com',
                'phone' => '0110923027',
                'location' => 'Mamora, Khartoum, Sudan',
                'facebook_url' => 'https://www.facebook.com/share/1Ck3ByTs1k/',
                'linkedin_url' => 'https://www.linkedin.com/in/tahleel-nazar-882972247',
                'youtube_url' => 'https://www.youtube.com/@tahleel1003',
            ]);
        }

        // 2. Seed Skills
        if (Skill::count() === 0) {
            $skills = [
                // Frontend
                ['name' => 'HTML5 & CSS3', 'category' => 'frontend', 'sort_order' => 1],
                ['name' => 'JavaScript', 'category' => 'frontend', 'sort_order' => 2],
                ['name' => 'Tailwind CSS', 'category' => 'frontend', 'sort_order' => 3],
                ['name' => 'Bootstrap', 'category' => 'frontend', 'sort_order' => 4],
                ['name' => 'Flutter', 'category' => 'frontend', 'sort_order' => 5],

                // Backend
                ['name' => 'Laravel Framework', 'category' => 'backend', 'sort_order' => 1],
                ['name' => 'PHP Core & OOP', 'category' => 'backend', 'sort_order' => 2],
                ['name' => 'MySQL & SQLite', 'category' => 'backend', 'sort_order' => 3],
                ['name' => 'Firebase', 'category' => 'backend', 'sort_order' => 4],

                // Data Science & ML
                ['name' => 'Python & ML Algorithms', 'category' => 'datascience', 'sort_order' => 1],
                ['name' => 'Deep Learning Models', 'category' => 'datascience', 'sort_order' => 2],
                ['name' => 'Data Mining', 'category' => 'datascience', 'sort_order' => 3],

                // Tools & Desktop
                ['name' => 'Git & GitHub', 'category' => 'tools', 'sort_order' => 1],
                ['name' => 'Electron.js & NativePHP', 'category' => 'tools', 'sort_order' => 2],
                ['name' => 'Agile / Project Management', 'category' => 'tools', 'sort_order' => 3],
            ];

            foreach ($skills as $skill) {
                Skill::create($skill);
            }
        }

        // 3. Seed Experiences
        if (Experience::count() === 0) {
            $experiences = [
                [
                    'role' => 'Full-Stack Web Developer (Freelance)',
                    'organization' => 'Self-Employed',
                    'period' => '2023 - Present',
                    'responsibilities' => "Developed and deployed custom web applications using Laravel, MySQL, and Tailwind CSS, managing the full SDLC from client requirements to production.\nConverted Laravel web applications into cross-platform desktop applications using Electron.js and NativePHP, delivering standalone (.exe) executables optimized for 100% offline functionality.\nLed the end-to-end project lifecycle ensuring on-time delivery.",
                    'is_current' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Teacher Assistant – Computer Science and Information Technology College',
                    'organization' => 'Sudan University of Science and Technology',
                    'period' => '2025 – present',
                    'responsibilities' => "Instruct and supervise computer science lab sessions and evaluating undergraduate coursework.\nMentor students through hands-on projects and continuous technical follow-ups, enhancing their practical programming and skills.",
                    'is_current' => true,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Educational Content Creator',
                    'organization' => 'YouTube (@tahleel1003)',
                    'period' => '2025 – present',
                    'responsibilities' => "Produced a comprehensive, hands-on Data Mining tutorial playlist, explained theoretical Data Mining concepts and their practical implementation (Python-based).\nFoster active engagement within the online student community, addressing technical queries and clarifying core data mining concepts, achieving 100% positive feedback from students.",
                    'is_current' => true,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Core Team Member',
                    'organization' => 'Google Developer Student Clubs (GDSC - OIU)',
                    'period' => '2023 – 2024',
                    'responsibilities' => "Led content strategy and planned for 10+ tech events, courses & conferences.",
                    'is_current' => false,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Student Academic Coordinator | Computer Science Department',
                    'organization' => 'Sudan University of Science and Technology (SUST)',
                    'period' => '2019 – 2023',
                    'responsibilities' => "Appointed Head of Department to coordinate academic operations for 50+ CS undergraduates across 8 core courses per semester, serving as official liaison between faculty and student body.\nCentralized and digitized lecture material distribution via (WhatsApp / Telegram channels), establishing a structured repository that improved resource accessibility by 90% and reduced faculty workload.",
                    'is_current' => false,
                    'sort_order' => 5,
                ],
            ];

            foreach ($experiences as $exp) {
                Experience::create($exp);
            }
        }
    }
}
