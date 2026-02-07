@extends('layouts.app')

@section('title', 'Compliance & Audit Dashboard')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Compliance Dashboard</h1>
            <p class="text-gray-400 mt-1">Audit trails, risk management, and regulatory compliance</p>
        </div>
        <div class="flex gap-3">
             <button class="btn btn-secondary">
                <i class="fas fa-search"></i> Search Logs
            </button>
            <button class="btn btn-primary">
                <i class="fas fa-file-signature"></i> Generate Audit Report
            </button>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid-cols-4 mb-8">
        <div class="card bg-slate-800">
            <div class="card-body text-center">
                 <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-3">
                    <span class="text-2xl font-bold">{{ $data['compliance_score'] ?? 0 }}%</span>
                </div>
                <h3 class="text-white font-medium">Compliance Score</h3>
                <p class="text-xs text-gray-400 mt-1">Overall System Health</p>
            </div>
        </div>

        <div class="card bg-slate-800">
            <div class="card-body text-center">
                 <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400 mb-3">
                    <span class="text-2xl font-bold">{{ $data['flagged_risks_count'] ?? 0 }}</span>
                </div>
                <h3 class="text-white font-medium">Flagged Risks</h3>
                <p class="text-xs text-gray-400 mt-1">Requiring Review</p>
            </div>
        </div>

        <div class="card bg-slate-800">
             <div class="card-body text-center">
                 <div class="w-16 h-16 mx-auto rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 mb-3">
                    <span class="text-2xl font-bold">{{ $data['log_entries_count'] ?? 0 }}</span>
                </div>
                <h3 class="text-white font-medium">Log Entries</h3>
                <p class="text-xs text-gray-400 mt-1">Last 24 Hours</p>
            </div>
        </div>

        <div class="card bg-slate-800">
             <div class="card-body text-center">
                 <div class="w-16 h-16 mx-auto rounded-full bg-purple-500/10 flex items-center justify-center text-purple-400 mb-3">
                    <span class="text-2xl font-bold">{{ $data['critical_breaches_count'] ?? 0 }}</span>
                </div>
                <h3 class="text-white font-medium">Critical Breaches</h3>
                <p class="text-xs text-gray-400 mt-1">Last 30 Days</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Risk Heatmap --}}
        <div class="card col-span-2">
            <div class="card-header">
                <h3 class="card-title">Risk Assessment Matrix</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-3 gap-1">
                    {{-- Header --}}
                    <div class="col-span-1"></div>
                    <div class="text-center text-xs text-gray-400 uppercase">Impact: Low</div>
                    <div class="text-center text-xs text-gray-400 uppercase">Impact: High</div>
                    
                    {{-- Row 1 --}}
                    <div class="flex items-center justify-end pr-2 text-xs text-gray-400 uppercase">Proba: High</div>
                    <div class="h-24 bg-yellow-500/20 border border-yellow-500/30 hover:bg-yellow-500/30 transition-colors p-2 flex flex-wrap content-start gap-1">
                         <span class="w-2 h-2 rounded-full bg-white opacity-50 tip" title="Operational Delay"></span>
                         <span class="w-2 h-2 rounded-full bg-white opacity-50 tip" title="Staff Turnover"></span>
                    </div>
                    <div class="h-24 bg-red-500/20 border border-red-500/30 hover:bg-red-500/30 transition-colors p-2 flex flex-wrap content-start gap-1">
                        <span class="w-3 h-3 rounded-full bg-red-500 shadow-lg shadow-red-500/50 animate-pulse tip" title="DATA BREACH"></span>
                    </div>

                    {{-- Row 2 --}}
                    <div class="flex items-center justify-end pr-2 text-xs text-gray-400 uppercase">Proba: Low</div>
                    <div class="h-24 bg-emerald-500/20 border border-emerald-500/30 hover:bg-emerald-500/30 transition-colors p-2 flex flex-wrap content-start gap-1">
                         <span class="w-2 h-2 rounded-full bg-white opacity-50 tip" title="Minor Glitch"></span>
                    </div>
                    <div class="h-24 bg-yellow-500/20 border border-yellow-500/30 hover:bg-yellow-500/30 transition-colors p-2 flex flex-wrap content-start gap-1">
                         <span class="w-2 h-2 rounded-full bg-white opacity-50 tip" title="Vendor Bankruptcy"></span>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="flex items-center gap-4 text-xs text-gray-400">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 bg-emerald-500/20 border border-emerald-500/30"></span> Low Risk</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 bg-yellow-500/20 border border-yellow-500/30"></span> Medium Risk</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 bg-red-500/20 border border-red-500/30"></span> Critical Risk</div>
                </div>
            </div>
        </div>

        {{-- Latest Audit Trails --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Live Audit Stream</h3>
            </div>
            <div class="max-h-[400px] overflow-y-auto">
                <div class="relative pl-8 py-2 border-l border-gray-700 ml-6 space-y-6">
                    @forelse($data['audit_logs'] ?? [] as $log)
                    <div class="relative">
                        <span class="absolute -left-[39px] top-1 w-5 h-5 rounded-full {{ $log->color ?? 'bg-slate-500' }} border-4 border-slate-900"></span>
                        <div class="bg-gray-800/50 p-3 rounded-lg border border-gray-700/50">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-xs font-bold text-gray-300">{{ $log->action }}</span>
                                <span class="text-[10px] text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-gray-400 leading-relaxed">{{ $log->description }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-gray-500 text-sm italic">No recent logs found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
