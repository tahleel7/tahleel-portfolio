<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('media')->latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        // Increase execution time & memory for large video uploads
        @ini_set('max_execution_time', '300');
        @ini_set('memory_limit', '1024M');
        @set_time_limit(300);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif,bmp|max:51200', // Up to 50MB
            'tech_stack' => 'required|string|max:255',
            'description' => 'required|string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,bmp|max:51200', // Up to 50MB per photo
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/ogg,video/x-matroska,video/webm,video/avi,video/mpeg,video/3gpp|max:1048576', // Up to 1GB
            'videos' => 'nullable|array',
            'videos.*' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/ogg,video/x-matroska,video/webm,video/avi,video/mpeg,video/3gpp|max:1048576',
        ], [
            'image.max' => 'The main thumbnail may not be greater than 50MB.',
            'gallery.*.max' => 'Each gallery image may not be greater than 50MB.',
            'video.max' => 'The video demo may not be greater than 1GB.',
            'video.mimetypes' => 'The video must be a valid video file (MP4, MOV, WEBM, MKV, AVI, etc.).',
            'videos.*.max' => 'Each video demo may not be greater than 1GB.',
            'videos.*.mimetypes' => 'Each video must be a valid video file (MP4, MOV, WEBM, MKV, AVI, etc.).',
        ]);

        $mainImagePath = $request->file('image')->store('projects', 'public');

        $project = Project::create([
            'title' => $request->title,
            'image' => $mainImagePath,
            'tech_stack' => $request->tech_stack,
            'description' => $request->description,
        ]);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $galleryFile) {
                if ($galleryFile && $galleryFile->isValid()) {
                    $path = $galleryFile->store('projects/media', 'public');
                    ProjectMedia::create([
                        'project_id' => $project->id,
                        'file_path' => $path,
                        'type' => 'image',
                    ]);
                }
            }
        }

        if ($request->hasFile('video') && $request->file('video')->isValid()) {
            $videoPath = $request->file('video')->store('projects/media', 'public');
            ProjectMedia::create([
                'project_id' => $project->id,
                'file_path' => $videoPath,
                'type' => 'video',
            ]);
        }

        if ($request->hasFile('videos')) {
            foreach ($request->file('videos') as $videoFile) {
                if ($videoFile && $videoFile->isValid()) {
                    $videoPath = $videoFile->store('projects/media', 'public');
                    ProjectMedia::create([
                        'project_id' => $project->id,
                        'file_path' => $videoPath,
                        'type' => 'video',
                    ]);
                }
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully with all media items!');
    }

    public function edit(Project $project)
    {
        $project->load('media');
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        @ini_set('max_execution_time', '300');
        @ini_set('memory_limit', '1024M');
        @set_time_limit(300);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,bmp|max:51200', 
            'tech_stack' => 'required|string|max:255',
            'description' => 'required|string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,bmp|max:51200', 
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/ogg,video/x-matroska,video/webm,video/avi,video/mpeg,video/3gpp|max:1048576', 
            'videos' => 'nullable|array',
            'videos.*' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/ogg,video/x-matroska,video/webm,video/avi,video/mpeg,video/3gpp|max:1048576',
        ], [
            'image.max' => 'The main thumbnail may not be greater than 50MB.',
            'gallery.*.max' => 'Each gallery image may not be greater than 50MB.',
            'video.max' => 'The video demo may not be greater than 1GB.',
            'video.mimetypes' => 'The video must be a valid video file (MP4, MOV, WEBM, MKV, AVI, etc.).',
            'videos.*.max' => 'Each video demo may not be greater than 1GB.',
            'videos.*.mimetypes' => 'Each video must be a valid video file (MP4, MOV, WEBM, MKV, AVI, etc.).',
        ]);

        $projectData = [
            'title' => $request->title,
            'tech_stack' => $request->tech_stack,
            'description' => $request->description,
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $projectData['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($projectData);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $galleryFile) {
                if ($galleryFile && $galleryFile->isValid()) {
                    $path = $galleryFile->store('projects/media', 'public');
                    ProjectMedia::create([
                        'project_id' => $project->id,
                        'file_path' => $path,
                        'type' => 'image',
                    ]);
                }
            }
        }

        if ($request->hasFile('video') && $request->file('video')->isValid()) {
            $videoPath = $request->file('video')->store('projects/media', 'public');
            ProjectMedia::create([
                'project_id' => $project->id,
                'file_path' => $videoPath,
                'type' => 'video',
            ]);
        }

        if ($request->hasFile('videos')) {
            foreach ($request->file('videos') as $videoFile) {
                if ($videoFile && $videoFile->isValid()) {
                    $videoPath = $videoFile->store('projects/media', 'public');
                    ProjectMedia::create([
                        'project_id' => $project->id,
                        'file_path' => $videoPath,
                        'type' => 'video',
                    ]);
                }
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully with media!');
    }

    public function deleteMedia(ProjectMedia $media)
    {
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }
        $media->delete();

        return back()->with('success', 'Media item removed successfully!');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        foreach ($project->media as $mediaItem) {
            Storage::disk('public')->delete($mediaItem->file_path);
        }
        
        $project->delete(); 
        
        return redirect()->route('admin.projects.index')->with('success', 'Project and all associated media deleted.');
    }
}