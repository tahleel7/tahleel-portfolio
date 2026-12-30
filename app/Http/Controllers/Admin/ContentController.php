<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::allAsMap();
        $defaults = SiteSetting::defaults();

        $heroStats = SiteSetting::decodeJson($settings['hero_stats_json'] ?? null, SiteSetting::decodeJson($defaults['hero_stats_json']));
        $eduItems = SiteSetting::decodeJson($settings['edu_items_json'] ?? null, SiteSetting::decodeJson($defaults['edu_items_json']));
        $certs = SiteSetting::decodeJson($settings['certs_json'] ?? null, SiteSetting::decodeJson($defaults['certs_json']));
        $orgs = SiteSetting::decodeJson($settings['orgs_json'] ?? null, SiteSetting::decodeJson($defaults['orgs_json']));
        $langs = SiteSetting::decodeJson($settings['langs_json'] ?? null, SiteSetting::decodeJson($defaults['langs_json']));

        return view('admin.content.edit', compact(
            'settings',
            'heroStats',
            'eduItems',
            'certs',
            'orgs',
            'langs'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'about_photo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $defaults = SiteSetting::defaults();
        $jsonKeys = ['hero_stats_json', 'edu_items_json', 'certs_json', 'orgs_json', 'langs_json'];
        $fileKeys = ['about_photo'];

        // 1. Save all scalar text settings
        foreach (array_keys($defaults) as $key) {
            if (in_array($key, $jsonKeys, true) || in_array($key, $fileKeys, true)) {
                continue;
            }
            if ($request->has($key)) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), $this->resolveGroup($key));
            }
        }

        // 2. Handle About achievement photo upload
        if ($request->hasFile('about_photo_file') && $request->file('about_photo_file')->isValid()) {
            $oldPhoto = SiteSetting::where('key', 'about_photo')->value('value');
            if ($oldPhoto && !str_starts_with($oldPhoto, 'images/') && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
            $path = $request->file('about_photo_file')->store('settings', 'public');
            SiteSetting::setValue('about_photo', $path, 'about');
        }

        // 3. Save repeatable lists as clean JSON arrays
        $this->saveRepeater($request, 'hero_stats', 'hero_stats_json', 'hero', ['value', 'title', 'subtitle']);
        $this->saveRepeater($request, 'edu_items', 'edu_items_json', 'about', ['title', 'subtitle']);
        $this->saveRepeater($request, 'certs', 'certs_json', 'credentials', ['title', 'meta', 'description']);
        $this->saveRepeater($request, 'orgs', 'orgs_json', 'credentials', ['title', 'meta', 'description']);

        if ($request->has('langs') && is_array($request->input('langs'))) {
            $cleanLangs = [];
            foreach ($request->input('langs') as $row) {
                $name = trim($row['name'] ?? '');
                if ($name === '') {
                    continue;
                }
                $percent = max(0, min(100, (int) ($row['percent'] ?? 100)));
                $cleanLangs[] = [
                    'name' => $name,
                    'level' => trim($row['level'] ?? ''),
                    'percent' => $percent,
                ];
            }
            SiteSetting::setValue('langs_json', json_encode($cleanLangs, JSON_UNESCAPED_UNICODE), 'credentials');
        }

        return redirect()->route('admin.content.edit')->with('success', 'All page sections, headings, and content blocks updated successfully!');
    }

    private function saveRepeater(Request $request, string $inputName, string $settingKey, string $group, array $fields): void
    {
        if (!$request->has($inputName) || !is_array($request->input($inputName))) {
            return;
        }

        $items = [];
        foreach ($request->input($inputName) as $row) {
            $entry = [];
            $hasContent = false;
            foreach ($fields as $field) {
                $val = trim((string) ($row[$field] ?? ''));
                $entry[$field] = $val;
                if ($val !== '') {
                    $hasContent = true;
                }
            }
            if ($hasContent) {
                $items[] = $entry;
            }
        }

        SiteSetting::setValue($settingKey, json_encode($items, JSON_UNESCAPED_UNICODE), $group);
    }

    private function resolveGroup(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'nav_'), str_starts_with($key, 'footer_'), $key === 'site_title' => 'navigation',
            str_starts_with($key, 'hero_') => 'hero',
            str_starts_with($key, 'about_'), str_starts_with($key, 'edu_') => 'about',
            str_starts_with($key, 'skill') => 'skills',
            str_starts_with($key, 'exp_') => 'experience',
            str_starts_with($key, 'projects_') => 'projects',
            str_starts_with($key, 'cred_'), in_array($key, ['certs_json', 'orgs_json', 'langs_json'], true) => 'credentials',
            str_starts_with($key, 'contact_') => 'contact',
            default => 'general',
        };
    }
}
