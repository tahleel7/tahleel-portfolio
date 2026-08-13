@extends('admin.layout')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Edit Project</h2>
            <p class="text-xs text-slate-400 mt-1">Update details, images, or demo for: {{ $project->title }}</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
            &larr; Back to list
        </a>
    </div>

    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl">
        <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Project Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Main Thumbnail Image</label>
                <div class="flex items-center gap-4 mb-3 bg-slate-950 p-3 rounded-xl border border-slate-800/60">
                    <img src="{{ asset('storage/' . $project->image) }}" class="w-20 h-12 object-cover rounded-lg border border-slate-800" alt="Current Image">
                    <span class="text-[11px] text-slate-500">Current active thumbnail. Uploading a new file will replace it.</span>
                </div>
                <input type="file" name="image" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Tech Stack *</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-b border-slate-800/60 py-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Add Gallery Images (Optional)</label>
                    <p class="text-[10px] text-slate-500 mb-2">Upload additional screenshots</p>
                    <input type="file" name="gallery[]" multiple class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Replace Video Demo (Optional)</label>
                    <p class="text-[10px] text-slate-500 mb-2">Supported formats: MP4, MOV</p>
                    <input type="file" name="video" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Description &amp; Solution Details *</label>
                <textarea name="description" rows="5" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 leading-relaxed">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/25">Update Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection