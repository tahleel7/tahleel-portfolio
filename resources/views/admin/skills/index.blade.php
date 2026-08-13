@extends('admin.layout')

@section('title', 'Manage Skills')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Header & Add Form -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Skills &amp; Tech Stack</h2>
            <p class="text-xs text-slate-400 mt-1">Add, update, or remove technical skills from each category.</p>
        </div>
    </div>

    <!-- Quick Add Skill Card -->
    <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl">
        <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider mb-4 flex items-center gap-2">
            <span>➕</span>
            <span>Add New Skill</span>
        </h3>

        <form action="{{ route('admin.skills.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="sm:col-span-5">
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Skill Name</label>
                <input type="text" name="name" placeholder="e.g. Next.js, Docker, PyTorch" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Category</label>
                <select name="category" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
                    <option value="frontend">🎨 Frontend Development</option>
                    <option value="backend">⚙️ Backend Development</option>
                    <option value="datascience">📊 Data Science &amp; ML</option>
                    <option value="tools">🛠️ Tools &amp; Desktop</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-lg shadow-indigo-600/25">
                    Add Skill
                </button>
            </div>
        </form>
    </div>

    <!-- Skills List by Category -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @php
            $categories = [
                'frontend' => ['title' => '🎨 Frontend Development', 'badge' => 'bg-blue-500/10 text-blue-400 border-blue-500/20'],
                'backend' => ['title' => '⚙️ Backend Development', 'badge' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'],
                'datascience' => ['title' => '📊 Data Science & ML', 'badge' => 'bg-purple-500/10 text-purple-400 border-purple-500/20'],
                'tools' => ['title' => '🛠️ Tools & Desktop', 'badge' => 'bg-amber-500/10 text-amber-400 border-amber-500/20'],
            ];
        @endphp

        @foreach($categories as $key => $catMeta)
            <div class="bg-slate-900/50 border border-slate-800/80 rounded-2xl p-6 shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800 mb-4">
                        <h4 class="font-bold text-white text-sm">{{ $catMeta['title'] }}</h4>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded border {{ $catMeta['badge'] }}">
                            {{ $skills->where('category', $key)->count() }} skills
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($skills->where('category', $key) as $skill)
                            <div class="flex items-center justify-between p-2.5 bg-slate-950/60 border border-slate-800/60 rounded-xl group hover:border-slate-700 transition-colors">
                                <span class="text-sm text-slate-200 font-medium">{{ $skill->name }}</span>
                                
                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-400/80 hover:text-rose-400 p-1 rounded hover:bg-rose-500/10 transition-colors" title="Delete">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 py-4 text-center">No skills added yet in this category.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>
@endsection
