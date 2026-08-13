<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::first() ?? new Profile();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'badge_title' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:255',
            'hero_bio' => 'nullable|string',
            'about_heading' => 'required|string|max:255',
            'about_text' => 'nullable|string',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'hero_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'cv_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $profile = Profile::first() ?? new Profile();

        $data = $request->only([
            'full_name',
            'badge_title',
            'hero_title',
            'hero_subtitle',
            'hero_bio',
            'about_heading',
            'about_text',
            'email',
            'phone',
            'location',
            'facebook_url',
            'linkedin_url',
            'youtube_url',
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        if ($request->hasFile('hero_bg_image')) {
            $data['hero_bg_image'] = $request->file('hero_bg_image')->store('profiles', 'public');
        }

        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Profile and About info updated successfully!');
    }
}
