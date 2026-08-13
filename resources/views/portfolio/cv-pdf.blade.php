<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas' }}</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        h1 {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .subtitle {
            font-size: 13px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .contact-info {
            font-size: 10px;
            color: #475569;
            margin-bottom: 12px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .contact-item {
            display: inline-block;
            margin-right: 12px;
        }
        .contact-item a {
            color: #4f46e5;
            text-decoration: none;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e1b4b;
            background-color: #f1f5f9;
            padding: 4px 8px;
            margin-top: 15px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #4f46e5;
        }
        .summary-text {
            text-align: justify;
            margin-bottom: 10px;
        }
        .item-header {
            font-weight: bold;
            color: #0f172a;
            margin-top: 6px;
        }
        .item-sub {
            font-style: italic;
            color: #475569;
            margin-bottom: 4px;
        }
        .item-sub span {
            float: right;
            font-style: normal;
            font-weight: bold;
            color: #64748b;
        }
        .item-list {
            margin: 0;
            padding-left: 15px;
            margin-bottom: 8px;
        }
        .item-list li {
            margin-bottom: 2px;
            text-align: justify;
        }
        .skills-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .skills-table td {
            padding: 4px 6px;
            vertical-align: top;
        }
        .skills-label {
            font-weight: bold;
            width: 25%;
            color: #334155;
        }
        .skills-value {
            width: 75%;
            color: #475569;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <!-- Name & Header -->
    <h1>{{ $profile->full_name ?? 'Tahleel Nazar Tagelsir Abbas' }}</h1>
    <div class="subtitle">{{ $profile->badge_title ?? 'Full Stack Developer' }}</div>

    <!-- Contact Info -->
    <div class="contact-info">
        @if($profile->location)
            <div class="contact-item">{{ $profile->location }}</div>
            <div class="contact-item">|</div>
        @endif
        @if($profile->phone)
            <div class="contact-item">Phone: {{ $profile->phone }}</div>
            <div class="contact-item">|</div>
        @endif
        <div class="contact-item">Email: <a href="mailto:{{ $profile->email ?? 'tahleelnazar168@gmail.com' }}">{{ $profile->email ?? 'tahleelnazar168@gmail.com' }}</a></div>
        <div class="contact-item">|</div>
        <div class="contact-item">Born: July 29, 2001</div>
        <br>
        @if($profile->linkedin_url)
            <div class="contact-item" style="margin-top: 4px;">LinkedIn: <a href="{{ $profile->linkedin_url }}">{{ $profile->linkedin_url }}</a></div>
            <div class="contact-item">|</div>
        @endif
        @if($profile->facebook_url)
            <div class="contact-item">Facebook: <a href="{{ $profile->facebook_url }}">{{ $profile->facebook_url }}</a></div>
            <div class="contact-item">|</div>
        @endif
        @if($profile->youtube_url)
            <div class="contact-item">YouTube: <a href="{{ $profile->youtube_url }}">{{ $profile->youtube_url }}</a></div>
        @endif
    </div>

    <!-- Professional Summary -->
    <div class="section-title">Professional Summary</div>
    <div class="summary-text">
        {{ $profile->hero_bio ?? 'Software Developer with 5 years of experience in designing, developing, and deploying professional web, mobile, and desktop applications. Proven expertise in full-stack web development using modern frameworks, alongside a strong academic background and practical experience in Data Science, Data Mining, and Machine Learning fields. Driven to transform complex ideas into highly efficient, scalable, and user-centric applications.' }}
    </div>

    <!-- Education -->
    <div class="section-title">Education</div>
    <div class="item-header">Bachelor of Science (Honours) in Computer Science</div>
    <div class="item-sub">Sudan University of Science and Technology <span>Oct 2017 &ndash; Mar 2023</span></div>
    <div class="clear"></div>
    <ul class="item-list">
        <li><strong>Classification:</strong> Graduated with First Class Honours (Ranked 1st in Computer Science Department).</li>
        <li><strong>GPA:</strong> 3.21 / 4.0.</li>
        <li><strong>College Honours List:</strong> 6 consecutive years (2017 &ndash; 2023).</li>
    </ul>

    <!-- Technical Skills -->
    <div class="section-title">Technical Skills</div>
    <table class="skills-table">
        @if(isset($skills['frontend']) && $skills['frontend']->count())
            <tr>
                <td class="skills-label">Frontend Development:</td>
                <td class="skills-value">{{ $skills['frontend']->pluck('name')->implode(', ') }}</td>
            </tr>
        @endif
        @if(isset($skills['backend']) && $skills['backend']->count())
            <tr>
                <td class="skills-label">Backend Development:</td>
                <td class="skills-value">{{ $skills['backend']->pluck('name')->implode(', ') }}</td>
            </tr>
        @endif
        @if(isset($skills['datascience']) && $skills['datascience']->count())
            <tr>
                <td class="skills-label">Data Science &amp; ML:</td>
                <td class="skills-value">{{ $skills['datascience']->pluck('name')->implode(', ') }}</td>
            </tr>
        @endif
        @if(isset($skills['tools']) && $skills['tools']->count())
            <tr>
                <td class="skills-label">Tools &amp; Desktop:</td>
                <td class="skills-value">{{ $skills['tools']->pluck('name')->implode(', ') }}</td>
            </tr>
        @endif
    </table>

    <!-- Work Experience & Volunteering -->
    <div class="section-title">Work Experience &amp; Volunteering</div>

    @if(isset($experiences) && $experiences->count())
        @foreach($experiences as $exp)
            <div class="item-header">{{ $exp->role }}</div>
            <div class="item-sub">{{ $exp->organization ?? 'Organization' }} <span>{{ $exp->period }}</span></div>
            <div class="clear"></div>
            @if(!empty($exp->responsibilities_array))
                <ul class="item-list">
                    @foreach($exp->responsibilities_array as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
        @endforeach
    @endif

    <!-- Personal Projects -->
    <div class="section-title">Personal Projects</div>

    @if(isset($projects) && $projects->count())
        @foreach($projects as $p)
            <div class="item-header">{{ $p->title }}</div>
            <div class="item-sub">Tech: {{ $p->tech_stack }}</div>
            <div class="clear"></div>
            <ul class="item-list">
                <li>{{ $p->description }}</li>
            </ul>
        @endforeach
    @else
        <div class="item-header">Hybrid CNN-BiLSTM Architecture for Financial Sentiment Analysis</div>
        <div class="item-sub">Deep Learning Project <span>Feb 2026</span></div>
        <div class="clear"></div>
        <ul class="item-list">
            <li>Architected hybrid CNN-BiLSTM model to analyze stock market sentiments of (4.3k financial texts in data-stock dataset), optimizing classification accuracy by combining convolutional and recurrent networks. Validation accuracy: 91.18%.</li>
        </ul>

        <div class="item-header">Dengue Diagnosis using CBC in Pregnant Women via CNN</div>
        <div class="item-sub">Gezira, Sudan <span>2025</span></div>
        <div class="clear"></div>
        <ul class="item-list">
            <li>Designed and developed a Convolutional Neural Network (CNN) architecture to perform binary classification, distinguishing between Dengue-positive and Dengue-negative pregnant women based on Complete Blood Count (CBC) data.</li>
        </ul>
    @endif

    <!-- Certificates & Awards -->
    <div class="section-title">Certificates &amp; Awards</div>
    <ul class="item-list">
        <li><strong>Academic Excellence Award</strong> | Faculty of Computer Science, SUST | 2017 &ndash; 2023: Recipient of 4 Certificates of Appreciation for sustained top academic performance.</li>
        <li><strong>Flutter Development Course Certificate</strong> | May 2022: Issued by Google Developer Student Clubs (GDSC).</li>
    </ul>

    <!-- Organizations & Memberships -->
    <div class="section-title">Organizations &amp; Memberships</div>
    <ul class="item-list">
        <li><strong>Institute of Electrical and Electronics Engineers (IEEE):</strong> Active member; attended workshops, technical sessions, and the IEEE SSYP 2022 conference.</li>
        <li><strong>Google Developer Student Clubs (GDSC - OIU):</strong> Core Team Member.</li>
    </ul>

    <!-- Languages -->
    <div class="section-title">Languages</div>
    <ul class="item-list">
        <li><strong>Arabic:</strong> Native.</li>
        <li><strong>English:</strong> Professional Working Proficiency.</li>
    </ul>

</body>
</html>
