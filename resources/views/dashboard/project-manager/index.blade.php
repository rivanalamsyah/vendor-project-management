@extends('layouts.app')

@section('title', 'Project Management')

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Project Dashboard</h1>
            <p class="text-slate-500 mt-1">Overview of all active projects and timelines.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('projects.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm">
                <i class="fas fa-filter"></i> Filter
            </a>
            <a href="{{ route('projects.create') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm shadow-md">
                <i class="fas fa-plus"></i> New Project
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Projects -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Active Projects</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['active_projects'] ?? 0) }}</div>
        </div>

        <!-- Total Budget -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-wallet text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Total Budget</h3>
            <div class="text-3xl font-bold text-slate-800">Rp {{ number_format($data['total_budget'] ?? 0, 0, ',', '.') }}</div>
        </div>

        <!-- Pending Milestones -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <i class="fas fa-flag text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Pending Milestones</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['pending_milestones'] ?? 0) }}</div>
        </div>

        <!-- Critical Risks -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-rose-50 text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Critical Risks</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['critical_risks'] ?? 0) }}</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Projects List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-800">Ongoing Projects</h3>
                <a href="{{ route('projects.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 hover:underline">View All</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-slate-400 border-b border-slate-100">
                            <th class="pb-3 font-semibold pl-4">Project Name</th>
                            <th class="pb-3 font-semibold">Progress</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 font-semibold">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        <!-- Dynamic Data -->
                        @forelse($data['recent_projects'] ?? [] as $project)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 pl-4 font-medium text-slate-700">{{ $project->name }}</td>
                            <td class="py-4 w-32">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $project->progress ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ $project->progress ?? 0 }}%</span>
                                </div>
                            </td>
                            <td class="py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    {{ ucfirst($project->status ?? 'Active') }}
                                </span>
                            </td>
                            <td class="py-4 text-slate-500">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400 italic">No active projects found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Risk Chart -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Risk Overview</h3>
            <div class="relative h-64 w-full bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                <i class="fas fa-chart-pie text-4xl mb-3 text-slate-300"></i>
                <span class="text-sm font-medium">Chart Visualization</span>
                <p class="text-xs text-slate-400 mt-1">Risks by Severity</p>
            </div>
        </div>
    </div>
</div>
@endsection
