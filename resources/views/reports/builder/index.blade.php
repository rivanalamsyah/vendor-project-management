@extends('layouts.app')

@section('title', 'Report Builder')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Report Builder</h1>
            <p class="text-slate-500 mt-1">Generate custom insight reports from system data.</p>
        </div>
        <div class="flex gap-3">
            <button class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-history"></i> Recent Generated
            </button>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> New Custom Report
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Report Templates --}}
        <div class="col-span-2 space-y-6">
            <h3 class="text-slate-800 font-bold border-b border-slate-200 pb-2">Available Templates</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Project Status Report --}}
                <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:shadow-md hover:border-indigo-300 transition-all duration-300 cursor-pointer">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                            <i class="fas fa-project-diagram text-xl"></i>
                        </div>
                        <i class="fas fa-arrow-right text-slate-300 group-hover:text-indigo-500 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Project Status Overview</h4>
                    <p class="text-sm text-slate-500 mt-2">Comprehensive summary of project progress, milestones, and risks.</p>
                </div>

                {{-- Vendor Performance --}}
                 <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:shadow-md hover:border-emerald-300 transition-all duration-300 cursor-pointer">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <i class="fas fa-arrow-right text-slate-300 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">Vendor Performance Scorecard</h4>
                    <p class="text-sm text-slate-500 mt-2">Evaluation metrics, delay tracking, and quality ratings per vendor.</p>
                </div>

                {{-- Financial Summary --}}
                 <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:shadow-md hover:border-amber-300 transition-all duration-300 cursor-pointer">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform">
                            <i class="fas fa-file-invoice-dollar text-xl"></i>
                        </div>
                        <i class="fas fa-arrow-right text-slate-300 group-hover:text-amber-500 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 group-hover:text-amber-700 transition-colors">Financial Executive Summary</h4>
                    <p class="text-sm text-slate-500 mt-2">Cash flow analysis, budget variance, and outstanding liabilities.</p>
                </div>

                {{-- Compliance Report --}}
                 <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:shadow-md hover:border-purple-300 transition-all duration-300 cursor-pointer">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <i class="fas fa-arrow-right text-slate-300 group-hover:text-purple-500 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <h4 class="text-lg font-bold text-slate-800 group-hover:text-purple-700 transition-colors">Audit & Compliance Log</h4>
                    <p class="text-sm text-slate-500 mt-2">System access logs, data changes, and security incidents.</p>
                </div>
            </div>
        </div>

        {{-- Generator Sidebar --}}
        <div class="space-y-6">
            <h3 class="text-slate-800 font-bold border-b border-slate-200 pb-2">Generation Criteria</h3>
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <form class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Report Type</label>
                        <div class="relative">
                            <select class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                <option>Project Status Overview</option>
                                <option>Vendor Performance</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Date Range</label>
                        <div class="relative mb-3">
                            <select class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                <option>Last 30 Days</option>
                                <option>Last Quarter</option>
                                <option>Year to Date</option>
                                <option>Custom Range</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                         <div class="grid grid-cols-2 gap-2">
                            <input type="date" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-slate-600 text-xs focus:outline-none focus:border-indigo-500">
                            <input type="date" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-slate-600 text-xs focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Format</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition-colors flex-1 justify-center">
                                <input type="radio" name="format" value="pdf" class="text-indigo-600 focus:ring-indigo-500" checked>
                                <span class="text-sm font-medium text-slate-700"><i class="far fa-file-pdf mr-1 text-red-500"></i> PDF</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition-colors flex-1 justify-center">
                                <input type="radio" name="format" value="excel" class="text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700"><i class="far fa-file-excel mr-1 text-green-600"></i> Excel</span>
                            </label>
                        </div>
                    </div>

                    <button class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center justify-center gap-2 mt-2">
                        <i class="fas fa-bolt"></i> Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
