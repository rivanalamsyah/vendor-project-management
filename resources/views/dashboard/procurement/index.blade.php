@extends('layouts.app')

@section('title', 'Procurement Overview')

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Procurement Overview</h1>
            <p class="text-slate-500 mt-1">Manage RFQs, contracts, and supplier relationships.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('procurement.rfq.create') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm shadow-md">
                <i class="fas fa-plus"></i> Create RFQ
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Open RFQs -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-file-invoice text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg border border-indigo-100">
                    Active
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Open RFQs</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['open_rfqs'] ?? 0) }}</div>
        </div>

        <!-- Pending Bids -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <i class="fas fa-gavel text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-rose-500 bg-rose-50 px-2 py-1 rounded-lg border border-rose-100">
                    Needs Review
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Pending Bids</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['pending_bids'] ?? 0) }}</div>
        </div>

        <!-- Active Vendors -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-building text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                    Verified
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Active Suppliers</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['active_vendors'] ?? 0) }}</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent RFQs Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-800">Recent RFQs</h3>
                <a href="{{ route('procurement.rfq.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 hover:underline">View All</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-slate-400 border-b border-slate-100">
                            <th class="pb-3 font-semibold pl-4">Title</th>
                            <th class="pb-3 font-semibold">Closing</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 font-semibold text-right pr-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        @forelse($data['recent_rfqs'] ?? [] as $rfq)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 pl-4">
                                <span class="font-medium text-slate-700 block">{{ $rfq->title ?? 'Untitled RFQ' }}</span>
                                <span class="text-xs text-slate-400 font-mono">{{ $rfq->rfq_number ?? 'RFQ-000' }}</span>
                            </td>
                            <td class="py-4 text-slate-500">{{ \Carbon\Carbon::parse($rfq->end_date ?? now())->format('M d, Y') }}</td>
                            <td class="py-4">
                                @php
                                    $statusColor = match($rfq->status ?? 'open') {
                                        'open' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'closed' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        'awarded' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                        default => 'bg-slate-100 text-slate-600'
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusColor }}">
                                    {{ ucfirst($rfq->status ?? 'Draft') }}
                                </span>
                            </td>
                            <td class="py-4 text-right pr-4">
                                <a href="{{ route('procurement.rfq.show', $rfq->id ?? 0) }}" class="text-slate-400 hover:text-indigo-600 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400 italic">No recent RFQs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Charts/Side Panel -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Spend Analysis</h3>
            <div class="relative h-64 w-full bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                <i class="fas fa-chart-pie text-4xl mb-3 text-slate-300"></i>
                <span class="text-sm font-medium">Chart Visualization</span>
                <p class="text-xs text-slate-400 mt-1">Spend by Category</p>
            </div>

            <div class="mt-8 space-y-4">
                <h4 class="text-sm font-bold text-slate-800">Quick Stats</h4>
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                    <span class="text-sm text-slate-500">Avg. Cycle Time</span>
                    <span class="text-sm font-bold text-slate-800">12 Days</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                    <span class="text-sm text-slate-500">Vendor Compliance</span>
                    <span class="text-sm font-bold text-emerald-600">94%</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
