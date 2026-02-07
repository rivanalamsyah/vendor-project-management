@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Welcome, {{ Auth::user()->name }} 👋</h1>
            <p class="text-slate-500 mt-1">Here's your personal overview for today.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('financial.reports.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm">
                <i class="fas fa-download"></i> Reports
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-tasks text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">My Tasks</h3>
            <div class="text-3xl font-bold text-slate-800">{{ $data['my_tasks_count'] ?? 0 }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-violet-50 text-violet-600 group-hover:bg-violet-600 group-hover:text-white transition-colors">
                    <i class="fas fa-project-diagram text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Active Projects</h3>
            <div class="text-3xl font-bold text-slate-800">{{ $data['active_projects_count'] ?? 0 }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Completed</h3>
            <div class="text-3xl font-bold text-slate-800">{{ $data['completed_projects_count'] ?? 0 }}</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Activity</h3>
        <div class="relative h-60 w-full bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
            <i class="fas fa-chart-line text-4xl mb-3 text-slate-300"></i>
            <span class="text-sm font-medium">No recent activity to show</span>
        </div>
    </div>
</div>
@endsection
