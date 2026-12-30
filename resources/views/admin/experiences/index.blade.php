@extends('admin.layout')

@section('title', 'Manage Experiences')

@section('content')
<div class="w-full space-y-5">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-5 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Career Timeline</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">Work Experience &amp; Volunteering</h2>
            <p class="text-xs text-slate-500 mt-1">Manage timeline roles, dates, organizations, and bullet-point accomplishments.</p>
        </div>
        <a href="{{ route('admin.experiences.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-all shadow-sm shadow-sky-600/20 inline-flex items-center gap-1.5">
            <span>+ Add Experience</span>
        </a>
    </div>

    <div class="space-y-4">
        @forelse($experiences as $experience)
            <div class="bg-white border border-sky-100 hover:border-sky-300 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row justify-between gap-6 transition-all">
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xs font-mono font-semibold text-sky-700 bg-sky-50 px-3 py-1 rounded-full border border-sky-200">
                            {{ $experience->period }}
                        </span>
                        @if($experience->is_current)
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                Current Role
                            </span>
                        @endif
                    </div>

                    <h3 class="text-lg font-extrabold text-slate-900">{{ $experience->role }}</h3>
                    @if($experience->organization)
                        <p class="text-xs sm:text-sm font-semibold text-sky-600">{{ $experience->organization }}</p>
                    @endif

                    @if(!empty($experience->responsibilities_array))
                        <ul class="space-y-1.5 text-xs sm:text-sm text-slate-600 list-disc pl-5 mt-2">
                            @foreach($experience->responsibilities_array as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex md:flex-col justify-end items-center gap-2 shrink-0">
                    <a href="{{ route('admin.experiences.edit', $experience) }}" class="bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white text-xs font-semibold px-4 py-2 rounded-xl border border-sky-200 transition-colors">
                        Edit
                    </a>
                    <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" onsubmit="return confirm('Delete this experience?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-semibold px-4 py-2 rounded-xl border border-rose-200 transition-colors cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white border border-sky-100 rounded-2xl p-12 text-center text-slate-400 text-sm">
                No custom experience records found. Click "+ Add Experience" to create one.
            </div>
        @endforelse
    </div>

</div>
@endsection
