@extends('admin.layout')

@section('title', 'Manage Projects & Gallery')

@section('content')
<div class="w-full space-y-5">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Portfolio Showcase</span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">Projects, Galleries &amp; Video Demos</h2>
            <p class="text-xs text-slate-500 mt-0.5">Showing {{ $projects->count() }} projects. Edit details, attach multiple photos, or upload demo videos.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="w-full sm:w-auto text-center justify-center bg-sky-600 hover:bg-sky-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-all shadow-sm shadow-sky-600/20 inline-flex items-center gap-1.5 shrink-0">
            <span>+ Add New Project</span>
        </a>
    </div>

    <!-- Desktop / Large Screen Table (Zero horizontal overflow, crisp columns) -->
    <div class="hidden lg:block bg-white border-2 border-sky-100 rounded-2xl overflow-hidden shadow-xs">
        <table class="w-full table-fixed text-left border-collapse text-sm">
            <thead>
                <tr class="bg-sky-50/80 border-b border-sky-100 text-slate-600 text-[11px] font-bold uppercase tracking-wider">
                    <th class="px-4 py-3.5 w-[110px]">Cover</th>
                    <th class="px-4 py-3.5 w-[36%]">Project</th>
                    <th class="px-4 py-3.5 w-[30%]">Tech Stack</th>
                    <th class="px-3 py-3.5 w-[12%] text-center">Media</th>
                    <th class="px-4 py-3.5 w-[180px] text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($projects as $project)
                    @php
                        $imgCount = $project->media->where('type', 'image')->count();
                        $vidCount = $project->media->where('type', 'video')->count();
                    @endphp
                    <tr class="hover:bg-sky-50/35 transition-colors align-middle">
                        <td class="px-4 py-3">
                            @if(!empty($project->image))
                                <img src="{{ asset('storage/' . $project->image) }}" class="w-20 h-12 object-cover rounded-xl border border-sky-100 shadow-2xs" alt="{{ $project->title }}">
                            @else
                                <div class="w-20 h-12 rounded-xl border border-dashed border-sky-200 bg-sky-50/60 flex items-center justify-center text-[10px] font-semibold text-sky-600">
                                    No Cover
                                </div>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900 text-sm leading-snug line-clamp-1" title="{{ $project->title }}">{{ $project->title }}</div>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-2 leading-relaxed" title="{{ $project->description }}">{{ $project->description }}</p>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(array_slice(array_filter(array_map('trim', explode(',', $project->tech_stack))), 0, 5) as $tech)
                                    <span class="text-[11px] bg-sky-50 text-sky-800 border border-sky-200/70 px-2 py-0.5 rounded-md font-medium">{{ $tech }}</span>
                                @endforeach
                                @php $totalTech = count(array_filter(array_map('trim', explode(',', $project->tech_stack)))); @endphp
                                @if($totalTech > 5)
                                    <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-semibold">+{{ $totalTech - 5 }}</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-3 py-3 text-center">
                            <div class="flex flex-col items-center gap-1">
                                @if($imgCount > 0)
                                    <span class="bg-sky-50 border border-sky-200 text-sky-700 px-2 py-0.5 rounded-full text-[11px] font-semibold whitespace-nowrap">
                                        {{ $imgCount }} Photo(s)
                                    </span>
                                @endif
                                @if($vidCount > 0)
                                    <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-2 py-0.5 rounded-full text-[11px] font-semibold whitespace-nowrap">
                                        {{ $vidCount }} Video(s)
                                    </span>
                                @endif
                                @if($imgCount === 0 && $vidCount === 0)
                                    <span class="text-slate-400 text-xs">&mdash;</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.projects.edit', $project->id) }}" class="bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white px-2.5 py-1.5 rounded-lg text-[11px] transition-all border border-sky-200 font-semibold whitespace-nowrap">
                                    Edit &amp; Media
                                </a>

                                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Delete this project permanently?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-2.5 py-1.5 rounded-lg text-[11px] transition-all border border-rose-200 font-semibold cursor-pointer whitespace-nowrap">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-slate-400 text-sm">No projects found. Click "+ Add New Project" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile & Tablet Card Grid (100% responsive, no horizontal scrolling) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:hidden">
        @forelse($projects as $project)
            @php
                $imgCount = $project->media->where('type', 'image')->count();
                $vidCount = $project->media->where('type', 'video')->count();
            @endphp
            <div class="bg-white border-2 border-sky-100 rounded-2xl p-4 shadow-xs space-y-3 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        @if(!empty($project->image))
                            <img src="{{ asset('storage/' . $project->image) }}" class="w-20 h-14 object-cover rounded-xl border border-sky-100 shrink-0" alt="{{ $project->title }}">
                        @else
                            <div class="w-20 h-14 rounded-xl border border-dashed border-sky-200 bg-sky-50/60 flex items-center justify-center text-[10px] font-semibold text-sky-600 shrink-0">
                                No Cover
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug">{{ $project->title }}</h3>
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @if($imgCount > 0)
                                    <span class="bg-sky-50 border border-sky-200 text-sky-700 px-2 py-0.5 rounded-full text-[10px] font-semibold">{{ $imgCount }} Photo(s)</span>
                                @endif
                                @if($vidCount > 0)
                                    <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-2 py-0.5 rounded-full text-[10px] font-semibold">{{ $vidCount }} Video(s)</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $project->description }}</p>

                    <div class="flex flex-wrap gap-1.5">
                        @foreach(array_slice(array_filter(array_map('trim', explode(',', $project->tech_stack))), 0, 6) as $tech)
                            <span class="text-[10px] bg-sky-50 text-sky-800 border border-sky-200/70 px-2 py-0.5 rounded-md font-medium">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center gap-2">
                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="flex-1 text-center bg-sky-600 hover:bg-sky-700 text-white px-3 py-2 rounded-xl text-xs font-semibold transition-all">
                        Edit &amp; Media
                    </a>
                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Delete this project permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-4 py-2 rounded-xl text-xs border border-rose-200 font-semibold transition-all cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-sky-100 rounded-2xl p-10 text-center text-slate-400 text-sm">
                No projects found. Click "+ Add New Project" to create one.
            </div>
        @endforelse
    </div>
</div>
@endsection
