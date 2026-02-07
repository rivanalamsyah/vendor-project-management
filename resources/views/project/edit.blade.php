@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('projects.index') }}" class="hover:text-indigo-600 transition-colors">Projects</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit Project</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit: {{ $project->name }}</h1>
        <p class="mt-1 text-slate-500">Modify project details, timeline, or resources.</p>
    </div>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
             {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-clipboard-list text-indigo-500"></i> Project Charter
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Project Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('name', $project->name) }}" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Project Category</label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="Internal" {{ $project->category == 'Internal' ? 'selected' : '' }}>Internal Project</option>
                                        <option value="Client" {{ $project->category == 'Client' ? 'selected' : '' }}>Client Billable</option>
                                        <option value="Procurement" {{ $project->category == 'Procurement' ? 'selected' : '' }}>Procurement Heavy</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Priority</label>
                                <div class="relative">
                                    <select name="priority" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="low" {{ $project->priority == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ $project->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ $project->priority == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="critical" {{ $project->priority == 'critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Description & Objectives</label>
                            <textarea name="description" rows="5" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">{{ old('description', $project->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-users-cog text-indigo-500"></i> Resource Planning
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Project Manager <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select name="project_manager_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                    <option value="">Select Manager</option>
                                    @foreach($projectManagers as $pm)
                                        <option value="{{ $pm->id }}" {{ $project->project_manager_id == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

             <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-indigo-500"></i> Timeline & Budget
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="planning" {{ $project->status == 'planning' ? 'selected' : '' }}>Planning</option>
                                        <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="on_hold" {{ $project->status == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $project->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Progress (%)</label>
                                <input type="number" name="progress" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $project->progress }}" min="0" max="100">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="start_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}" required>
                        </div>
                        <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date (Est.) <span class="text-rose-500">*</span></label>
                            <input type="date" name="end_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}" required>
                        </div>
                        <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Total Budget</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                                <input type="number" name="budget" class="w-full pl-8 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $project->budget }}" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Update Project
                    </button>
                    <a href="{{ route('projects.show', $project->id) }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                    
                    <button type="button" onclick="if(confirm('Are you sure you want to delete this project?')) document.getElementById('delete-project-form').submit();" class="w-full py-2 text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg text-sm font-medium transition-colors mt-2">
                         <i class="fas fa-trash mr-1"></i> Delete Project
                    </button>
                </div>
             </div>
        </div>
    </form>
    
    <form id="delete-project-form" action="{{ route('projects.destroy', $project->id) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endsection
