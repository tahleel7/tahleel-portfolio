@extends('admin.layout')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Edit Project</h2>
            <p class="text-xs text-slate-400 mt-1">Manage project details, media gallery, and video demo: {{ $project->title }}</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
            &larr; Back to list
        </a>
    </div>

    <!-- Existing Media Gallery Management Section -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
        <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider flex items-center gap-2">
            <span>🖼️</span>
            <span>Current Media Gallery &amp; Demos</span>
        </h3>

        <!-- Existing Gallery Images -->
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-3">Existing Gallery Images ({{ $project->media->where('type', 'image')->count() }})</label>
            @if($project->media->where('type', 'image')->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach($project->media->where('type', 'image') as $mediaItem)
                        <div class="group relative aspect-video rounded-xl overflow-hidden border border-slate-800 bg-slate-950 shadow-md">
                            <img src="{{ asset('storage/' . $mediaItem->file_path) }}" class="w-full h-full object-cover">
                            
                            <form action="{{ route('admin.projects.media.destroy', $mediaItem->id) }}" method="POST" onsubmit="return confirm('Delete this gallery photo?');" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white text-[11px] font-bold p-1.5 rounded-lg shadow-lg" title="Delete Photo">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 italic bg-slate-950/60 p-4 rounded-xl border border-slate-800/60">No gallery images uploaded yet for this project.</p>
            @endif
        </div>

        <!-- Existing Video Demo -->
        @if($project->media->where('type', 'video')->count() > 0)
            <div class="pt-4 border-t border-slate-800/60">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-xs font-semibold text-slate-300">Existing Video Demo</label>
                    @foreach($project->media->where('type', 'video') as $videoMedia)
                        <form action="{{ route('admin.projects.media.destroy', $videoMedia->id) }}" method="POST" onsubmit="return confirm('Delete this video demo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 bg-rose-950/40 border border-rose-500/20 px-3 py-1 rounded-lg">
                                🗑️ Remove Video
                            </button>
                        </form>
                    @endforeach
                </div>
                @foreach($project->media->where('type', 'video') as $videoMedia)
                    <div class="max-w-md aspect-video rounded-xl overflow-hidden border border-slate-800 bg-slate-950">
                        <video controls preload="metadata" class="w-full h-full">
                            <source src="{{ asset('storage/' . $videoMedia->file_path) }}" type="video/mp4">
                            Your browser does not support video.
                        </video>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Edit Form -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
        <form id="edit-project-form" action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Project Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Main Thumbnail Image</label>
                <div class="flex items-center gap-4 mb-3 bg-slate-950 p-3 rounded-xl border border-slate-800/60">
                    <img src="{{ asset('storage/' . $project->image) }}" class="w-20 h-12 object-cover rounded-lg border border-slate-800" alt="Current Image">
                    <span class="text-[11px] text-slate-500">Current active thumbnail. Uploading a new file will replace it (up to 50MB).</span>
                </div>
                <input type="file" id="main-image-input" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                <div id="main-image-preview" class="hidden mt-3">
                    <img src="" class="h-28 rounded-xl object-cover border border-slate-700 shadow-md">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Tech Stack (Comma separated) *</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <!-- Upload Additional Media -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-b border-slate-800/80 py-6">
                <!-- Add More Gallery Images -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-300">Add More Gallery Images</label>
                        <span class="text-[10px] text-indigo-400 font-mono">Multiple allowed</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Selected images will be added to the project gallery.</p>
                    <input type="file" id="gallery-input" name="gallery[]" multiple accept="image/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                    
                    <div id="gallery-preview-container" class="hidden mt-3">
                        <p class="text-[11px] text-slate-400 font-semibold mb-2" id="gallery-count"></p>
                        <div id="gallery-grid" class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 bg-slate-950/80 rounded-xl border border-slate-800"></div>
                    </div>
                </div>

                <!-- Replace / Add Video Demo -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-300">Upload / Replace Video Demo</label>
                        <span class="text-[10px] text-blue-400 font-mono">Up to 1GB</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Uploading a new video replaces any existing video demo.</p>
                    <input type="file" id="video-input" name="video" accept="video/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer">
                    
                    <div id="video-preview-info" class="hidden mt-3 p-3 bg-slate-950 rounded-xl border border-slate-800 text-xs text-blue-300 flex items-center gap-2">
                        <span>📹</span>
                        <span id="video-filename" class="truncate font-mono"></span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Description &amp; Solution Details *</label>
                <textarea name="description" rows="5" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 leading-relaxed transition-colors">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" id="submit-btn" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-lg shadow-indigo-600/25 flex items-center gap-2">
                    <span id="btn-text">💾 Update Changes</span>
                    <span id="btn-spinner" class="hidden animate-spin">🔄</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Thumbnail Preview
    document.getElementById('main-image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('main-image-preview');
        if (file) {
            const img = preview.querySelector('img');
            img.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });

    // Gallery Multiple Previews
    document.getElementById('gallery-input').addEventListener('change', function(e) {
        const files = e.target.files;
        const container = document.getElementById('gallery-preview-container');
        const grid = document.getElementById('gallery-grid');
        const countText = document.getElementById('gallery-count');
        
        grid.innerHTML = '';
        if (files.length > 0) {
            countText.textContent = `Selected ${files.length} new gallery image(s):`;
            Array.from(files).forEach((file, index) => {
                const item = document.createElement('div');
                item.className = 'relative aspect-video rounded-lg overflow-hidden border border-slate-700 bg-slate-900';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'w-full h-full object-cover';
                item.appendChild(img);
                grid.appendChild(item);
            });
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    });

    // Video Preview Info
    document.getElementById('video-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const info = document.getElementById('video-preview-info');
        const nameSpan = document.getElementById('video-filename');
        if (file) {
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            nameSpan.textContent = `${file.name} (${sizeMB} MB)`;
            info.classList.remove('hidden');
        } else {
            info.classList.add('hidden');
        }
    });

    // Form Submit Loading Feedback
    document.getElementById('edit-project-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        const text = document.getElementById('btn-text');
        const spinner = document.getElementById('btn-spinner');
        
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        text.textContent = 'Uploading & updating media, please wait...';
        spinner.classList.remove('hidden');
    });
</script>
@endsection