@extends('admin.layout')

@section('title', 'Manage Experiences')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Work Experience &amp; Volunteering</h2>
            <p class="text-xs text-slate-400 mt-1">Manage timeline items, dates, roles, and accomplishments.</p>
        </div>
        <a href="{{ route('admin.experiences.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-1.5">
            <span>➕ Add Experience</span>
        </a>
    </div>

    <!-- Experiences List -->
    <div class="space-y-4">
        @forelse($experiences as $experience)
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl flex flex-col md:flex-row justify-between gap-6 hover:border-slate-700 transition-colors">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-xs font-mono text-indigo-400 bg-indigo-500/10 px-2.5 py-1 rounded-md border border-indigo-500/20 font-semibold">
                            {{ $experience->period }}
                        </span>
                        @if($experience->is_current)
                            <span class="text-[10px] uppercase font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20">
                                Current Role
                            </span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-white">{{ $experience->role }}</h3>
                    @if($experience->organization)
                        <p class="text-xs font-medium text-slate-400">{{ $experience->organization }}</p>
                    @endif

                    @if(!empty($experience->responsibilities_array))
                        <ul class="space-y-1.5 text-xs text-slate-300 list-disc pl-5 mt-2">
                            @foreach($experience->responsibilities_array as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex md:flex-col justify-end items-center gap-2 shrink-0">
                    <a href="{{ route('admin.experiences.edit', $experience) }}" class="bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" onsubmit="return confirm('Delete this experience?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-950/40 hover:bg-rose-900/60 text-rose-400 text-xs font-semibold px-3 py-1.5 rounded-lg border border-rose-500/20 transition-colors">
                            🗑️ Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-12 text-center text-slate-500 text-sm">
                No experience records found. Click "Add Experience" to create one.
            </div>
        @endforelse
    </div>

</div>
@endsection
