@extends('admin.layout')

@section('title', 'Create Project')

@section('content')
<div class="w-full max-w-5xl mx-auto space-y-5">
    <div class="flex items-center justify-between pb-4 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">New Showcase Item</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">Create New Project</h2>
            <p class="text-xs text-slate-500 mt-1">Add project details, cover thumbnail, multiple gallery images, and video demos.</p>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-slate-500 hover:text-sky-600 transition-colors">
            &larr; Back to list
        </a>
    </div>

    <div class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs">
        <form id="project-form" action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Project Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Smart School ERP Suite" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Main Thumbnail Cover Image *</label>
                <input type="file" id="main-image-input" name="image" accept="image/*" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">
                <div id="main-image-preview" class="hidden mt-3">
                    <img src="" class="h-32 rounded-xl object-cover border border-sky-200 shadow-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tech Stack (Comma separated) *</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="Laravel, Tailwind CSS, Alpine.js, MySQL" required class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all">
            </div>

            <!-- Gallery & Video Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-y border-slate-100 py-6">
                <!-- Multi Image Gallery -->
                <div class="space-y-2 p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800">Gallery Images (Multiple)</label>
                        <span class="text-[10px] text-sky-700 font-mono font-semibold">Up to 50MB each</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Hold Ctrl / Cmd to select multiple screenshots.</p>
                    <input type="file" id="gallery-input" name="gallery[]" multiple accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">

                    <div id="gallery-preview-container" class="hidden mt-3">
                        <p class="text-[11px] text-sky-700 font-semibold mb-2" id="gallery-count"></p>
                        <div id="gallery-grid" class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-sky-100"></div>
                    </div>
                </div>

                <!-- Video Demos Upload (Multiple) -->
                <div class="space-y-2 p-4 rounded-2xl bg-sky-50/40 border border-sky-100">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800">Video Demos (Multiple)</label>
                        <span class="text-[10px] text-sky-700 font-mono font-semibold">MP4, MOV, WEBM</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Select one or more recorded demo videos (up to 1GB each).</p>
                    <input type="file" id="video-input" name="videos[]" multiple accept="video/*" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-700 cursor-pointer">

                    <div id="video-preview-info" class="hidden mt-3 space-y-2 max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-sky-100"></div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Description &amp; Architecture Details *</label>
                <textarea name="description" rows="5" required placeholder="Describe the system architecture, features, and impact..." class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 leading-relaxed transition-all">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">Cancel</a>
                <button type="submit" id="submit-btn" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-md shadow-sky-600/20 flex items-center gap-2 cursor-pointer">
                    <span id="btn-text">Save Project</span>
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
            countText.textContent = `Selected ${files.length} gallery image(s):`;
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
