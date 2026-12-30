@extends('admin.layout')

@section('title', 'Edit Project')

@section('content')
<div class="w-full space-y-5">
    <div class="flex items-center justify-between pb-4 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Edit Showcase Item</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $project->title }}</h2>
            <p class="text-xs text-slate-500 mt-1">Manage project details, photo gallery, and video demos.</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-slate-500 hover:text-sky-600 transition-colors">
            &larr; Back to list
        </a>
    </div>

    <!-- Existing Media Gallery Management Section -->
    <div class="bg-white border border-sky-100 rounded-2xl p-6 shadow-xs space-y-6">
        <h3 class="text-xs font-bold text-sky-700 uppercase tracking-wider">Current Media Gallery &amp; Demos</h3>

        <!-- Existing Gallery Images -->
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-3">Existing Gallery Images ({{ $project->media->where('type', 'image')->count() }})</label>
            @if($project->media->where('type', 'image')->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach($project->media->where('type', 'image') as $mediaItem)
                        <div class="group relative aspect-video rounded-xl overflow-hidden border border-sky-100 bg-slate-100 shadow-2xs">
                            <img src="{{ asset('storage/' . $mediaItem->file_path) }}" class="w-full h-full object-cover">

                            <form action="{{ route('admin.projects.media.destroy', $mediaItem->id) }}" method="POST" onsubmit="return confirm('Delete this gallery photo?');" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold px-2 py-1 rounded-lg shadow-md cursor-pointer" title="Delete Photo">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 italic bg-slate-50 p-4 rounded-xl border border-slate-200/70">No gallery images uploaded yet for this project.</p>
            @endif
        </div>

        <!-- Existing Video Demos -->
        @if($project->media->where('type', 'video')->count() > 0)
            <div class="pt-4 border-t border-slate-100">
                <label class="block text-xs font-semibold text-slate-700 mb-3">Existing Video Demos ({{ $project->media->where('type', 'video')->count() }})</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($project->media->where('type', 'video') as $videoMedia)
                        <div class="rounded-xl overflow-hidden border border-sky-100 bg-slate-50 p-2.5 space-y-2">
                            <div class="aspect-video rounded-lg overflow-hidden bg-slate-950">
                                <video controls preload="metadata" class="w-full h-full">
                                    <source src="{{ asset('storage/' . $videoMedia->file_path) }}" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>
                            <div class="flex justify-end">
                                <form action="{{ route('admin.projects.media.destroy', $videoMedia->id) }}" method="POST" onsubmit="return confirm('Delete this video demo?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-white hover:bg-rose-600 bg-rose-50 border border-rose-200 px-3 py-1 rounded-lg transition-colors cursor-pointer">
                                        Remove Video
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Edit Form -->
    <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs">
        <form id="edit-project-form" action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Project Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Main Thumbnail Image</label>
                <div class="flex items-center gap-4 mb-3 bg-sky-50/40 p-3 rounded-xl border border-sky-100">
                    @if(!empty($project->image))
                        <img src="{{ asset('storage/' . $project->image) }}" class="w-24 h-14 object-cover rounded-lg border border-sky-200" alt="Current Image">
                        <span class="text-xs text-slate-500">Current active thumbnail. Uploading a new file will replace it (up to 50MB).</span>
                    @else
                        <div class="w-24 h-14 rounded-lg border border-dashed border-sky-300 bg-white flex items-center justify-center text-[10px] font-semibold text-sky-600">No Cover</div>
                        <span class="text-xs text-slate-500">No cover image uploaded yet. Upload one below to display it in the project gallery.</span>
                    @endif
                </div>
                <input type="file" id="main-image-input" name="image" accept="image/*" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                <div id="main-image-preview" class="hidden mt-3">
                    <img src="" class="h-32 rounded-xl object-cover border border-sky-200 shadow-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tech Stack (Comma separated) *</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all">
            </div>

            <!-- Upload Additional Media -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-y border-slate-100 py-6">
                <div class="space-y-2 p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800">Add More Gallery Images</label>
                        <span class="text-[10px] text-sky-700 font-mono font-semibold">Multiple allowed</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Selected images will be added to the project gallery.</p>
                    <input type="file" id="gallery-input" name="gallery[]" multiple accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">

                    <div id="gallery-preview-container" class="hidden mt-3">
                        <p class="text-[11px] text-sky-700 font-semibold mb-2" id="gallery-count"></p>
                        <div id="gallery-grid" class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-sky-100"></div>
                    </div>
                </div>

                <div class="space-y-2 p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800">Add Video Demos</label>
                        <span class="text-[10px] text-sky-700 font-mono font-semibold">Up to 1GB each</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Selected videos will be added to this project's video gallery.</p>
                    <input type="file" id="video-input" name="videos[]" multiple accept="video/*" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">

                    <div id="video-preview-info" class="hidden mt-3 space-y-2 max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-sky-100"></div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Description &amp; Solution Details *</label>
                <textarea name="description" rows="5" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 leading-relaxed transition-all">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">Cancel</a>
                <button type="submit" id="submit-btn" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-md shadow-sky-600/20 flex items-center gap-2 cursor-pointer">
                    <span id="btn-text">Update Changes</span>
                    <span id="btn-spinner" class="hidden animate-spin">⏳</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('main-image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('main-image-preview');
        if (file) {
            preview.querySelector('img').src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });

    document.getElementById('gallery-input').addEventListener('change', function(e) {
        const files = e.target.files;
        const container = document.getElementById('gallery-preview-container');
        const grid = document.getElementById('gallery-grid');
        const countText = document.getElementById('gallery-count');

        grid.innerHTML = '';
        if (files.length > 0) {
            countText.textContent = `Selected ${files.length} new gallery image(s):`;
            Array.from(files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'relative aspect-video rounded-lg overflow-hidden border border-sky-200 bg-slate-100';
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

    document.getElementById('video-input').addEventListener('change', function(e) {
        const files = e.target.files;
        const info = document.getElementById('video-preview-info');
        info.innerHTML = '';
        if (files.length > 0) {
            Array.from(files).forEach(file => {
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                const row = document.createElement('div');
                row.className = 'p-2.5 bg-sky-50 rounded-lg border border-sky-200 text-xs text-sky-800 flex items-center justify-between gap-2';
                row.innerHTML = `<span class="truncate font-mono">🎬 ${file.name}</span><span class="shrink-0 text-[10px] text-slate-500">${sizeMB} MB</span>`;
                info.appendChild(row);
            });
            info.classList.remove('hidden');
        } else {
            info.classList.add('hidden');
        }
    });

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
