@extends('layouts.app')

@section('title', 'RFQ Management')
@section('meta_description', 'Manage and track all Request for Quotations (RFQs). Create new requests, view supplier bids, and control your procurement process efficiently.')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Request for Quotations</h1>
            <p class="mt-1 text-slate-500">Manage all your procurement requests and bidding processes.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search RFQs..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-filter text-slate-400"></i> <span class="hidden sm:inline">Filter</span>
            </button>
            <a href="{{ route('procurement.rfq.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> Create RFQ
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">#ID</th>
                        <th class="px-6 py-4 tracking-wider">RFQ Title</th>
                        <th class="px-6 py-4 tracking-wider">Project</th>
                        <th class="px-6 py-4 tracking-wider">Budget Est.</th>
                        <th class="px-6 py-4 tracking-wider">Closing Date</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                        <th class="px-6 py-4 tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rfqs as $rfq)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-indigo-600">{{ $rfq->rfq_number }}</td>
                            <td class="px-6 py-4">
                                <span class="block font-bold text-slate-900">{{ $rfq->title }}</span>
                                <span class="text-xs text-slate-500 mt-0.5">By {{ $rfq->creator->name ?? 'System' }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $rfq->project->name ?? 'General Procurement' }}</td>
                            <td class="px-6 py-4 font-mono text-sm text-slate-700">Rp {{ number_format($rfq->items->sum(fn($i) => $i->quantity * $i->unit_price), 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-slate-500 text-xs font-medium bg-slate-100 px-2 py-1 rounded-lg w-fit">
                                    <i class="far fa-calendar-alt text-slate-400"></i>
                                    {{ $rfq->deadline ? $rfq->deadline->format('M d, Y') : 'N/A' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = match($rfq->status) {
                                        'open' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                        'closed' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        'draft' => 'bg-slate-50 text-slate-600 border-slate-100', // Changed draft to slate to match design
                                        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        default => 'bg-slate-50 text-slate-600 border-slate-100'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClasses }} capitalize">
                                    {{ ucfirst($rfq->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('procurement.rfq.show', $rfq->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-slate-50 transition-all mb-1" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('procurement.rfq.edit', $rfq->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-slate-50 transition-all mb-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-inbox text-2xl text-slate-300"></i>
                                    </div>
                                    <p class="text-lg font-medium text-slate-900">No RFQs found</p>
                                    <p class="text-sm">Create your first request to begin.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $rfqs->links() }}
        </div>
    </div>
@endsection
