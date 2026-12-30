<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Default values matching the live portfolio so every field is pre-filled
     * and the public site renders completely even before any admin edit.
     */
    public static function defaults(): array
    {
        return [
            // Navigation & Footer
            'site_title' => 'Tahleel Nazar Tagelsir Abbas — Full Stack Software Engineer',
            'site_favicon' => 'favicon.ico',
            'nav_brand' => 'Tahleel',
            'nav_brand_accent' => '.dev',
            'nav_home' => 'Home',
            'nav_about' => 'About & Education',
            'nav_skills' => 'Skills',
            'nav_experience' => 'Experience',
            'nav_projects' => 'Projects',
            'nav_credentials' => 'Credentials',
            'nav_download_cv' => 'Download CV',
            'nav_contact' => 'Contact Me',
            'footer_left' => 'Tahleel Nazar Tagelsir Abbas © 2026. All rights reserved.',
            'footer_right' => 'Full Stack Software Engineer · Khartoum, Sudan',

            // Hero Buttons, Portrait Badges & Stats
            'hero_btn_projects' => 'Explore Projects',
            'hero_btn_cv' => 'Download CV (PDF)',
            'hero_btn_contact' => 'Contact Me',
            'hero_badge_top_value' => '5+',
            'hero_badge_top_label' => 'Years Experience',
            'hero_badge_bottom_value' => '1st',
            'hero_badge_bottom_title' => 'First Class Honours',
            'hero_badge_bottom_subtitle' => 'B.Sc. CS · GPA 3.21 / 4.0',
            'hero_stats_json' => json_encode([
                ['value' => '5+ Years', 'title' => 'Full-Stack Engineering', 'subtitle' => 'Web, Mobile & Offline Desktop'],
                ['value' => 'Rank #1', 'title' => 'CS Department (SUST)', 'subtitle' => '6x College Honours List'],
                ['value' => '10+', 'title' => 'Systems & AI Models', 'subtitle' => 'ERPs, Portals, CNN & BiLSTM'],
                ['value' => '8 Roles', 'title' => 'Industry & Academia', 'subtitle' => 'Engineer, TA & Content Creator'],
            ], JSON_UNESCAPED_UNICODE),

            // 01. About & Education
            'about_eyebrow' => '01 . About & Education',
            'about_summary_title' => 'Professional Summary',
            'about_photo' => 'images/about-achievement.jpg',
            'about_photo_title' => 'Academic Excellence',
            'about_photo_subtitle' => '4x Certificate of Appreciation · SUST',
            'about_photo_badge' => '#1',
            'edu_badge' => 'Education',
            'edu_period' => 'Oct 2017 – Mar 2023',
            'edu_degree' => 'Bachelor of Science (Honours) in Computer Science',
            'edu_university' => 'Sudan University of Science and Technology (SUST)',
            'edu_items_json' => json_encode([
                ['title' => 'First Class Honours', 'subtitle' => 'Ranked 1st in CS Department'],
                ['title' => 'GPA: 3.21 / 4.0', 'subtitle' => 'Sustained Excellence'],
                ['title' => 'Honours List', 'subtitle' => '6 consecutive years (2017–2023)'],
            ], JSON_UNESCAPED_UNICODE),

            // 02. Technical Skills
            'skills_eyebrow' => '02 . Technical Skills',
            'skills_heading' => 'Core Technologies & Engineering Capabilities',
            'skills_subtitle' => 'Full-spectrum stack covering languages, web & mobile frameworks, offline desktop packaging, databases, AI/ML, and product delivery.',
            'skill_cat_languages' => 'Programming Languages',
            'skill_cat_frontend' => 'Frontend & Mobile',
            'skill_cat_backend' => 'Backend & Desktop',
            'skill_cat_databases' => 'Databases & Storage',
            'skill_cat_datascience' => 'Data Science & AI',
            'skill_cat_delivery' => 'Quality & Product Delivery',
            'skill_cat_tools' => 'Tools & Platforms',

            // 03. Experience & Volunteering
            'exp_eyebrow' => '03 . Experience & Volunteering',
            'exp_heading' => 'Career Timeline',
            'exp_filter_all' => 'All Roles',
            'exp_filter_engineering' => 'Engineering',
            'exp_filter_academic' => 'Academic & Teaching',
            'exp_filter_community' => 'Community',
            'exp_current_badge' => 'Current',

            // 04. Projects & Systems
            'projects_eyebrow' => '04 . Portfolio & Systems',
            'projects_heading' => 'Featured Systems & Research Projects',
            'projects_filter_all' => 'All Projects',
            'projects_filter_enterprise' => 'Enterprise & Web',
            'projects_filter_ai' => 'AI & Deep Learning',
            'projects_filter_healthtech' => 'Desktop & HealthTech',
            'projects_filter_academic' => 'Academic & Early',
            'projects_featured_badge' => 'Featured Project',
            'projects_tech_label' => 'Technologies Used',
            'projects_live_btn' => 'Live Site',

            // 05. Credentials, Organizations & Languages
            'cred_eyebrow' => '05 . Credentials & Community',
            'cred_heading' => 'Awards, Memberships & Languages',
            'cred_certs_title' => 'Certificates & Awards',
            'cred_orgs_title' => 'Organizations & Memberships',
            'cred_lang_title' => 'Languages & Personal Info',
            'cred_dob_label' => 'Date of Birth',
            'cred_dob_value' => 'July 29, 2001',
            'cred_location_label' => 'Location',
            'cred_phone_label' => 'Phone',
            'certs_json' => json_encode([
                [
                    'title' => 'Academic Excellence Award',
                    'meta' => 'Faculty of Computer Science, SUST · 2017 – 2023',
                    'description' => 'Recipient of 4 Certificates of Appreciation for sustained top academic performance.',
                ],
                [
                    'title' => 'College Scientific Innovation Award',
                    'meta' => 'Graduation Project (Grade "A") · 2023',
                    'description' => 'Honored for the autonomous Drone Pharmacy Ordering & Delivery System.',
                ],
                [
                    'title' => 'Flutter Development Course Certificate',
                    'meta' => 'Google Developer Student Clubs (GDSC) · May 2022',
                    'description' => '',
                ],
            ], JSON_UNESCAPED_UNICODE),
            'orgs_json' => json_encode([
                [
                    'title' => 'Institute of Electrical and Electronics Engineers (IEEE)',
                    'meta' => 'Active Member',
                    'description' => 'Attended workshops, technical sessions, and the IEEE SSYP 2022 conference.',
                ],
                [
                    'title' => 'Google Developer Student Clubs (GDSC - OIU)',
                    'meta' => 'Core Team Member · 2023',
                    'description' => 'Led content strategy and planned 10+ tech events, courses & conferences.',
                ],
            ], JSON_UNESCAPED_UNICODE),
            'langs_json' => json_encode([
                ['name' => 'Arabic', 'level' => 'Native', 'percent' => 100],
                ['name' => 'English', 'level' => 'Professional Working Proficiency', 'percent' => 90],
            ], JSON_UNESCAPED_UNICODE),

            // 06. Contact
            'contact_eyebrow' => '06 . Get In Touch',
            'contact_heading' => "Let's Build Something Great Together",
            'contact_subtitle' => 'Available for full-stack software engineering, enterprise web/ERP architecture, offline desktop solutions, and data science / AI consulting.',
            'contact_email_label' => 'Email',
            'contact_phone_label' => 'Phone',
            'contact_linkedin_label' => 'LinkedIn',
            'contact_linkedin_sub' => 'Connect Professionally',
            'contact_youtube_label' => 'YouTube & Facebook',
            'contact_youtube_sub' => '@tahleel1003',
            'contact_facebook_link' => 'Facebook Profile →',
            'contact_cv_link' => 'Download Full PDF CV →',
        ];
    }

    /**
     * Load all settings merged over defaults in a single query.
     */
    public static function allAsMap(): array
    {
        $defaults = self::defaults();

        try {
            $stored = self::pluck('value', 'key')->toArray();
        } catch (\Throwable $e) {
            return $defaults;
        }

        foreach ($stored as $k => $v) {
            if ($v !== null && $v !== '') {
                $defaults[$k] = $v;
            }
        }

        return $defaults;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    public static function decodeJson(?string $json, array $fallback = []): array
    {
        if (empty($json)) {
            return $fallback;
        }

        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : $fallback;
    }
}
