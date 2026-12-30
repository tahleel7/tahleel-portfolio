@extends('admin.layout')

@section('title', 'Manage Skills')

@section('content')
<div class="w-full space-y-6">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-5 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Technical Stack</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">Skills &amp; Capabilities</h2>
            <p class="text-xs text-slate-500 mt-1">Add, edit, or remove skills across all 7 portfolio categories.</p>
        </div>
    </div>

    <!-- Quick Add Skill Card -->
    <div class="bg-white border border-sky-200/80 rounded-2xl p-6 shadow-xs">
        <h3 class="text-xs font-bold text-sky-700 uppercase tracking-wider mb-4">Add New Skill</h3>

        <form action="{{ route('admin.skills.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="sm:col-span-5">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Skill Name *</label>
                <input type="text" name="name" placeholder="e.g. Laravel, Python, Flutter, PyTorch" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all" required>
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Category *</label>
                <select name="category" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all" required>
                    <option value="languages">Programming Languages</option>
                    <option value="frontend">Frontend &amp; Mobile</option>
                    <option value="backend">Backend &amp; Desktop</option>
                    <option value="databases">Databases &amp; Storage</option>
                    <option value="datascience">Data Science &amp; AI</option>
                    <option value="delivery">Quality &amp; Product Delivery</option>
                    <option value="tools">Tools &amp; Platforms</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-sm shadow-sky-600/20 cursor-pointer">
                    + Add Skill
                </button>
            </div>
        </form>
    </div>

    <!-- Skills List by Category -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $categories = [
                'languages' => 'Programming Languages',
                'frontend' => 'Frontend & Mobile',
                'backend' => 'Backend & Desktop',
                'databases' => 'Databases & Storage',
                'datascience' => 'Data Science & AI',
                'delivery' => 'Quality & Product Delivery',
                'tools' => 'Tools & Platforms',
            ];
        @endphp

        @foreach($categories as $key => $catTitle)
            <div class="bg-white border border-sky-100 rounded-2xl p-5 shadow-xs flex flex-col justify-between {{ $key === 'tools' ? 'md:col-span-2 lg:col-span-3' : '' }}">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <h4 class="font-bold text-slate-900 text-sm">{{ $catTitle }}</h4>
                        <span class="text-[11px] font-mono font-semibold px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">
                            {{ $skills->where('category', $key)->count() }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        @forelse($skills->where('category', $key) as $skill)
                            <div class="flex items-center justify-between gap-2 p-2 bg-slate-50/70 border border-slate-200/70 rounded-xl hover:border-sky-200 transition-colors">
                                <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="flex-1 flex items-center gap-1.5">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="category" value="{{ $skill->category }}">
                                    <input type="text" name="name" value="{{ $skill->name }}" class="w-full bg-transparent text-xs sm:text-sm text-slate-800 font-medium px-2 py-1 rounded-lg focus:bg-white focus:outline-none focus:ring-1 focus:ring-sky-400">
                                    <button type="submit" class="text-[11px] font-semibold text-sky-600 hover:text-sky-700 px-2 py-1 rounded-lg hover:bg-sky-50 cursor-pointer shrink-0">Save</button>
                                </form>

                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Delete this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 px-2 py-1 rounded-lg hover:bg-rose-50 transition-colors cursor-pointer" title="Delete">
                                        &times;
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 py-4 text-center">No custom skills added yet in this category.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
