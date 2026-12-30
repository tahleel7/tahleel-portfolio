<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;
use Dompdf\Options;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first() ?? new Profile();
        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');
        $experiences = Experience::orderBy('sort_order')->get();
        $projects = Project::with('media')->latest()->get();
        $settings = SiteSetting::allAsMap();

        return view('portfolio.index', compact('profile', 'skills', 'experiences', 'projects', 'settings'));
    }

    public function downloadCv()
    {
        $profile = Profile::first() ?? new Profile();

        if ($profile->cv_file && Storage::disk('public')->exists($profile->cv_file)) {
            return Storage::disk('public')->download($profile->cv_file, 'tahleel_nazar_cv.pdf');
        }

        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');
        $experiences = Experience::orderBy('sort_order')->get();
        $projects = Project::latest()->get();
        $settings = SiteSetting::allAsMap();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        
        $html = view('portfolio.cv-pdf', compact('profile', 'skills', 'experiences', 'projects', 'settings'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="tahleel_nazar_cv.pdf"');
    }
}