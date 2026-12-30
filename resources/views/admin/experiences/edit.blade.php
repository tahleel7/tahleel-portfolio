@extends('admin.layout')

@section('title', 'Edit Experience')

@section('content')
<div class="w-full max-w-4xl mx-auto space-y-5">

    <div class="flex items-center justify-between pb-4 border-b border-sky-100">
        <div>
            <span class="text-sky-600 text-[11px] font-bold tracking-widest uppercase">Edit Timeline Entry</span>
            <h2 class="text-2xl font-black text-slate-900 mt-0.5">Edit Experience</h2>
            <p class="text-xs text-slate-500 mt-1">Update career, academic, or volunteering details.</p>
        </div>
        <a href="{{ route('admin.experiences.index') }}" class="text-xs font-semibold text-slate-500 hover:text-sky-600 transition-colors">
            &larr; Back to list
        </a>
    </div>

    <form action="{{ route('admin.experiences.update', $experience) }}" method="POST" class="bg-white border border-sky-100 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Role / Job Title *</label>
                <input type="text" name="role" value="{{ old('role', $experience->role) }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Organization / Company</label>
                <input type="text" name="organization" value="{{ old('organization', $experience->organization) }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Period / Date Range *</label>
                <input type="text" name="period" value="{{ old('period', $experience->period) }}" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all" required>
            </div>

            <div class="flex items-center gap-3 pt-6">
                <input type="checkbox" id="is_current" name="is_current" value="1" {{ old('is_current', $experience->is_current) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                <label for="is_current" class="text-xs font-semibold text-slate-700 cursor-pointer">Currently working in this role</label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Responsibilities &amp; Achievements (one point per line)</label>
            <textarea name="responsibilities" rows="6" class="w-full bg-slate-50/70 border border-slate-200 rounded-xl p-4 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-sky-500 transition-all leading-relaxed">{{ old('responsibilities', $experience->responsibilities) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.experiences.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">Cancel</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition-all shadow-sm shadow-sky-600/20 cursor-pointer">
                Update Experience
            </button>
        </div>
    </form>

</div>
@endsection
