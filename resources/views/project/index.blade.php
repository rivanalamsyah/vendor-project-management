@extends('layouts.app')

@section('title', 'Project Portfolio')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Project Portfolio</h1>
            <p class="mt-1 text-slate-500">Track progress, milestones, and resource allocation.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search Projects..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-filter text-slate-400"></i> <span class="hidden sm:inline">Filter</span>
            </button>
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> New Project
            </a>
            @endcan
        </div>
    </div>

    @if($projects->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 bg-white border border-slate-200 border-dashed rounded-3xl animate-fade-in-up">
            <div class="w-20 h-20 mb-6 bg-indigo-50 rounded-full flex items-center justify-center">
                <i class="fas fa-folder-open text-3xl text-indigo-400"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">No Projects Found</h3>
            <p class="text-slate-500 mb-6 text-center max-w-xs">Get started by creating your first project to track milestones and resources.</p>
            <a href="{{ route('projects.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm">
                Create Project
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full animate-fade-in-up" style="animation-delay: {{ $loop->index * 50 }}ms">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/10 to-purple-500/10 flex items-center justify-center text-indigo-600 font-bold text-lg group-hover:scale-110 transition-transform duration-300">
                         {{ substr($project->name, 0, 1) }}
                    </div>
                    @php
                        $statusClasses = match($project->status) {
                            'active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            'delayed' => 'bg-amber-50 text-amber-600 border-amber-100',
                            'completed' => 'bg-blue-50 text-blue-600 border-blue-100',
                            'on_hold' => 'bg-slate-50 text-slate-600 border-slate-100',
                            'cancelled' => 'bg-rose-50 text-rose-600 border-rose-100',
                            default => 'bg-slate-50 text-slate-600 border-slate-100'
                        };
                        $statusText = ucfirst(str_replace('_', ' ', $project->status));
                    @endphp
                    <span class="py-1 px-3 rounded-full text-xs font-semibold border {{ $statusClasses }}">
                        {{ $statusText }}
                    </span>
                </div>
                
                <div class="mb-4 flex-1">
                    <h3 class="text-lg font-bold text-slate-900 mb-1 leading-tight group-hover:text-indigo-600 transition-colors">
                        <a href="{{ route('projects.show', $project->id) }}" class="focus:outline-none">
                            {{-- <span class="absolute inset-0" aria-hidden="true"></span> --}}
                            {{ $project->name }}
                        </a>
                    </h3>
                    <p class="text-sm text-slate-500 line-clamp-2">{{ $project->description ?? 'No description provided.' }}</p>
                </div>

                <div class="space-y-4">
                    <!-- Progress Bar -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="font-medium text-slate-600">Progress</span>
                            <span class="font-bold text-indigo-600">{{ $project->progress ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full transition-all duration-1000 ease-out" style="width: {{ $project->progress ?? 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Meta Info -->
                    <!-- Actions & Meta -->
                    <div class="pt-4 mt-auto border-t border-slate-100">
                        <div class="flex items-center justify-between mb-4 text-xs text-slate-500">
                             <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-600 border border-slate-200" title="Project Manager">
                                    {{ substr($project->projectManager->name ?? '?', 0, 1) }}
                                </div>
                                <span class="truncate max-w-[80px]">{{ $project->projectManager->name ?? 'Unassigned' }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 bg-slate-50 px-2 py-1 rounded-md border border-slate-100">
                                <i class="far fa-calendar-alt text-slate-400"></i> 
                                <span>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d') : 'TBD' }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2 relative z-10 w-full sm:w-auto">
                            <a href="{{ route('projects.show', $project->id) }}" class="flex-1 px-3 py-2 bg-slate-50 hover:bg-white border border-slate-200 hover:border-indigo-300 text-slate-600 hover:text-indigo-600 rounded-lg text-sm font-medium transition-all shadow-sm hover:shadow-md text-center flex items-center justify-center gap-2">
                                <i class="fas fa-eye"></i> View
                            </a>
                            @can('update', $project)
                            <a href="{{ route('projects.edit', $project->id) }}" class="px-3 py-2 bg-slate-50 hover:bg-white border border-slate-200 hover:border-amber-300 text-slate-600 hover:text-amber-600 rounded-lg text-sm font-medium transition-all shadow-sm hover:shadow-md text-center" title="Edit Project">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('delete', $project)
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-full flex items-center justify-center bg-slate-50 hover:bg-white border border-slate-200 hover:border-rose-300 text-slate-600 hover:text-rose-600 rounded-lg text-sm font-medium transition-all shadow-sm hover:shadow-md text-center" title="Delete Project">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Add New Card (Optional, or just keep button at top) --}}
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="group border-2 border-dashed border-slate-200 rounded-2xl p-6 flex flex-col items-center justify-center min-h-[300px] hover:border-indigo-400 hover:bg-slate-50/50 transition-all duration-300 cursor-pointer">
                <div class="w-14 h-14 rounded-full bg-slate-50 group-hover:bg-white border border-slate-200 group-hover:border-indigo-200 flex items-center justify-center text-slate-400 group-hover:text-indigo-500 transition-all duration-300 mb-4 shadow-sm group-hover:shadow-md">
                    <i class="fas fa-plus text-xl"></i>
                </div>
                <h3 class="text-slate-500 font-medium group-hover:text-indigo-600 transition-colors">Create New Project</h3>
            </a>
            @endcan
        </div>

        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
