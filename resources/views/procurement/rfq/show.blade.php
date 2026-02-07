@extends('layouts.app')

@section('title', 'RFQ Details')

@section('content')
    {{-- Header Actions --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="animate-fade-in-up">
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('procurement.rfq.index') }}" class="hover:text-indigo-600 transition-colors">RFQs</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-slate-900 font-medium">{{ $rfq->rfq_number }}</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $rfq->title }}</h1>
                @php
                    $statusClasses = match($rfq->status) {
                        'open' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'closed' => 'bg-slate-100 text-slate-600 border-slate-200',
                        'draft' => 'bg-slate-50 text-slate-600 border-slate-100',
                        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100'
                    };
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClasses }} capitalize">
                    <i class="fas fa-circle text-[6px] mr-1.5"></i> {{ $rfq->status }}
                </span>
            </div>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
            @if(Auth::user()->role->name == 'vendor')
                <a href="{{ route('procurement.bid.submit', $rfq->id) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                    <i class="fas fa-gavel"></i> Submit Bid
                </a>
            @else
                <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                    <i class="fas fa-file-pdf text-rose-500"></i> Export PDF
                </button>
                <a href="{{ route('procurement.rfq.edit', $rfq->id) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                    <i class="fas fa-edit"></i> Edit RFQ
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in-up delay-200">
        {{-- Left Column: Details --}}
        <div class="col-span-2 space-y-8">
            {{-- Overview Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-align-left text-indigo-500"></i> Description & Scope
                    </h3>
                </div>
                <div class="p-6">
                    <p class="text-slate-600 leading-relaxed mb-6">
                        {{ $rfq->description ?? 'No description provided.' }}
                    </p>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 pt-6 border-t border-slate-100">
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Project</span>
                            <span class="block text-sm font-semibold text-slate-800 mt-1">{{ $rfq->project->name ?? 'General' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Type</span>
                            <span class="block text-sm font-semibold text-slate-800 mt-1 capitalize">{{ $rfq->category ?? 'Goods' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Created By</span>
                            <span class="block text-sm font-semibold text-slate-800 mt-1">{{ $rfq->creator->name ?? 'System' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Created On</span>
                            <span class="block text-sm font-semibold text-slate-800 mt-1">{{ $rfq->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                 <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-list text-indigo-500"></i> Requested Items
                    </h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">Total Items: 3</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-3 w-12 text-center">#</th>
                                <th class="px-6 py-3">Item Name</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3 text-center">Qty</th>
                                <th class="px-6 py-3 text-center">Unit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rfq->items as $index => $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-center text-slate-400 font-mono text-xs">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-slate-500 text-xs">{{ $item->description }}</td>
                                <td class="px-6 py-4 text-center font-mono font-medium text-slate-900">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-center text-xs font-bold text-slate-400 uppercase">{{ $item->unit }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-6 py-4 text-center text-slate-500">No items listed.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Bids Received (Admin View) --}}
            @if(Auth::user()->role->name != 'vendor')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-hand-holding-usd text-indigo-500"></i> Received Bids
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Vendor</th>
                                <th class="px-6 py-3">Submitted Date</th>
                                <th class="px-6 py-3">Total Amount</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                             @forelse($rfq->bids as $bid)
                             <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-semibold text-indigo-600">{{ $bid->vendor->name ?? 'Unknown Vendor' }}</td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $bid->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 font-bold text-slate-900">Rp {{ number_format($bid->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-50 text-slate-600 border border-slate-100 capitalize">{{ $bid->status ?? 'submitted' }}</span></td>
                                <td class="px-6 py-4 text-right"><button class="text-xs font-bold text-slate-500 hover:text-indigo-600">View</button></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-6 py-4 text-center text-slate-500">No bids received yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column: Timeline & Stats --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-clock text-indigo-500"></i> Timeline
                    </h3>
                </div>
                <div class="p-6">
                    <div class="relative pl-6 border-l-2 border-slate-100 space-y-8">
                        <div class="relative">
                            <span class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-white border-2 border-emerald-500"></span>
                            <h4 class="text-sm font-bold text-slate-900">Opening Date</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $rfq->created_at->format('M d, Y') }} (Started)</p>
                        </div>
                        <div class="relative">
                             <span class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-indigo-500 border-2 border-indigo-100 shadow-[0_0_0_4px_rgba(99,102,241,0.2)]"></span>
                            <h4 class="text-sm font-bold text-indigo-600">Status</h4>
                            <p class="text-xs text-indigo-500 font-medium mt-0.5 capitalize">{{ $rfq->status }}</p>
                        </div>
                         <div class="relative">
                            <span class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-slate-200 border-2 border-slate-300"></span>
                            <h4 class="text-sm font-bold text-slate-400">Deadline</h4>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $rfq->deadline ? $rfq->deadline->format('M d, Y') : 'Unknown' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-wallet text-indigo-500"></i> Budget Info
                    </h3>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase">Estimated Budget</span>
                        {{-- Calculate from items cost if available, otherwise 0 --}}
                        <span class="text-lg font-bold text-slate-900">Rp {{ number_format($rfq->items->sum(fn($i) => $i->quantity * $i->unit_price), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-paperclip text-indigo-500"></i> Attachments
                    </h3>
                </div>
                <div class="p-4">
                         <div class="p-4 text-center text-sm text-slate-500 italic">No attachments (Feature Pending)</div>
                </div>
            </div>
        </div>
    </div>
@endsection
