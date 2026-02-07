@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reports Module</h1>
    <p class="mt-1 text-slate-500">Generate and export system-wide reports.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in-up">
    <!-- Financial Report -->
    <a href="{{ route('financial.reports.index') }}" class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md hover:border-indigo-300 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-chart-line text-xl"></i>
        </div>
        <h3 class="font-bold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">Financial Analysis</h3>
        <p class="text-sm text-slate-500">Detailed breakdown of revenue, expenses, and cash flow projections.</p>
    </a>

    <!-- Vendor Performance -->
    <a href="#" class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md hover:border-indigo-300 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-star-half-alt text-xl"></i>
        </div>
        <h3 class="font-bold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">Vendor Performance</h3>
        <p class="text-sm text-slate-500">Evaluation metrics, risk assessments, and compliance scores.</p>
    </a>

    <!-- Procurement Activity -->
    <a href="#" class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md hover:border-indigo-300 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
             <i class="fas fa-shopping-basket text-xl"></i>
        </div>
        <h3 class="font-bold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">Procurement Activity</h3>
        <p class="text-sm text-slate-500">RFQ turnaround times, award statistics, and spending by category.</p>
    </a>

    <!-- Project Status -->
    <a href="#" class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md hover:border-indigo-300 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
             <i class="fas fa-project-diagram text-xl"></i>
        </div>
        <h3 class="font-bold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">Project Status</h3>
        <p class="text-sm text-slate-500">Gantt progress, milestone completion rates, and delay analysis.</p>
    </a>
</div>
@endsection
