@extends('admin.layout')

@section('title', 'Edit Experience')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
        <div>
            <h2 class="text-2xl font-bold text-white">Edit Experience</h2>
            <p class="text-xs text-slate-400 mt-1">Update career or volunteering details.</p>
        </div>
        <a href="{{ route('admin.experiences.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
            &larr; Back to list
        </a>
    </div>

    <form action="{{ route('admin.experiences.update', $experience) }}" method="POST" class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Role / Job Title</label>
                <input type="text" name="role" value="{{ old('role', $experience->role) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Organization / Company</label>
                <input type="text" name="organization" value="{{ old('organization', $experience->organization) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-2">Period / Date Range</label>
                <input type="text" name="period" value="{{ old('period', $experience->period) }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors" required>
            </div>

            <div class="flex items-center gap-3 pt-6">
                <input type="checkbox" id="is_current" name="is_current" value="1" {{ old('is_current', $experience->is_current) ? 'checked' : '' }} class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-indigo-600 focus:ring-indigo-500">
                <label for="is_current" class="text-xs font-semibold text-slate-300 cursor-pointer">Currently working here</label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-2">Responsibilities &amp; Achievements (Enter each point on a new line)</label>
            <textarea name="responsibilities" rows="6" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors leading-relaxed">{{ old('responsibilities', $experience->responsibilities) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('admin.experiences.index') }}" class="px-5 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors">Cancel</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/25">
                Update Experience
            </button>
        </div>
    </form>

</div>
@endsection
