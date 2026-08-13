@extends('admin.layout')

@section('title', 'Create Project')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Create New Project</h2>
            <p class="text-xs text-slate-400 mt-1">Add a new application, thumbnail, high-res gallery, and video demo.</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
            &larr; Back to list
        </a>
    </div>

    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
        <form id="project-form" action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Project Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. AI-Powered Healthcare Diagnostics" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Main Thumbnail Cover Image *</label>
                <input type="file" id="main-image-input" name="image" accept="image/*" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                <div id="main-image-preview" class="hidden mt-3">
                    <img src="" class="h-28 rounded-xl object-cover border border-slate-700 shadow-md">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Tech Stack (Comma separated) *</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="Laravel, Tailwind CSS, Python, MySQL" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <!-- Gallery & Video Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-b border-slate-800/80 py-6">
                <!-- Multi Image Gallery -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-300">Multiple Gallery Images</label>
                        <span class="text-[10px] text-indigo-400 font-mono">Select multiple</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Hold Ctrl / Cmd or shift to select multiple screenshots (up to 50MB each).</p>
                    <input type="file" id="gallery-input" name="gallery[]" multiple accept="image/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                    
                    <!-- Gallery Preview Container -->
                    <div id="gallery-preview-container" class="hidden mt-3">
                        <p class="text-[11px] text-slate-400 font-semibold mb-2" id="gallery-count"></p>
                        <div id="gallery-grid" class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 bg-slate-950/80 rounded-xl border border-slate-800"></div>
                    </div>
                </div>

                <!-- Video Demo Upload -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-300">Video Demo (Up to 1GB)</label>
                        <span class="text-[10px] text-blue-400 font-mono">MP4, MOV, WEBM</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Upload recorded screen demos or presentation videos.</p>
                    <input type="file" id="video-input" name="video" accept="video/*" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2 text-xs text-slate-400 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer">
                    
                    <div id="video-preview-info" class="hidden mt-3 p-3 bg-slate-950 rounded-xl border border-slate-800 text-xs text-blue-300 flex items-center gap-2">
                        <span>📹</span>
                        <span id="video-filename" class="truncate font-mono"></span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Description &amp; Details *</label>
                <textarea name="description" rows="5" required placeholder="Describe the system architecture, features, and problems solved..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 leading-relaxed transition-colors">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" id="submit-btn" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-lg shadow-indigo-600/25 flex items-center gap-2">
                    <span id="btn-text">💾 Save Project</span>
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
            countText.textContent = `Selected ${files.length} gallery image(s):`;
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
    document.getElementById('project-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        const text = document.getElementById('btn-text');
        const spinner = document.getElementById('btn-spinner');
        
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        text.textContent = 'Uploading media, please wait...';
        spinner.classList.remove('hidden');
    });
</script>
@endsection