@extends('layouts.app')

@section('title', 'Vendor Portal')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Vendor Portal</h1>
            <p class="text-slate-500 mt-1">Manage your profile, bids, and contracts efficiently.</p>
        </div>
        <div class="flex gap-3">
             <button class="px-4 py-2 bg-white border border-slate-200 text-slate-700 font-medium rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <i class="fas fa-edit mr-2"></i> Update Profile
            </button>
            <a href="{{ route('procurement.rfq.index') }}" class="px-4 py-2 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <i class="fas fa-search mr-2"></i> Browse RFQs
            </a>
        </div>
    </div>

    <!-- Welcome & Stats Banner -->
    <div class="rounded-2xl bg-gradient-to-br from-indigo-900 via-slate-900 to-slate-900 p-8 shadow-xl relative overflow-hidden text-white">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-16 -mt-16 blur-2xl"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-500/10 rounded-full -ml-12 -mb-12 blur-2xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex-1">
                <h2 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
                <div class="text-indigo-100/80 text-lg mb-6 max-w-2xl leading-relaxed">
                    You have <strong class="text-white">{{ $data['active_contracts_count'] ?? 0 }} active contracts</strong> and 
                    <strong class="text-white">{{ $data['pending_invitations_count'] ?? 0 }} pending invitations</strong>. 
                    Your current performance rating is <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">{{ $data['performance_rating'] ?? 0 }}%</span>
                </div>
                <div class="flex flex-wrap gap-4">
                    <div class="px-4 py-3 bg-white/10 backdrop-blur-sm rounded-xl border border-white/10 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                             <i class="fas fa-check-circle text-lg"></i>
                        </div>
                        <div>
                            <p class="text-xs text-indigo-200 uppercase tracking-wide font-semibold">Quality Score</p>
                            <p class="text-xl font-bold">{{ $data['quality_score'] ?? 0 }}%</p>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-white/10 backdrop-blur-sm rounded-xl border border-white/10 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center text-amber-400">
                             <i class="fas fa-clock text-lg"></i>
                        </div>
                         <div>
                            <p class="text-xs text-indigo-200 uppercase tracking-wide font-semibold">Timeliness</p>
                            <p class="text-xl font-bold">{{ $data['timeliness_score'] ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Performance Circle (Visual) -->
            <div class="relative">
                <svg class="w-32 h-32 md:w-40 md:h-40 transform -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="8" class="text-slate-700/50" />
                    <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="8" class="text-indigo-500" stroke-dasharray="{{ ($data['performance_rating'] ?? 0) * 2.83 }} 283" stroke-linecap="round" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl md:text-3xl font-bold">{{ $data['performance_rating'] ?? 0 }}%</span>
                    <span class="text-[10px] uppercase tracking-wider text-indigo-300">Rating</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Open Bid Opportunities -->
        <div class="xl:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800">Open Bid Opportunities</h3>
                 <a href="{{ route('procurement.rfq.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 flex items-center gap-1 group">
                    View All <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4">
                @forelse($data['open_bid_opportunities'] ?? [] as $rfq)
                <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-[0_2px_15px_-4px_rgba(0,0,0,0.05)] hover:shadow-md hover:border-indigo-100 transition-all group">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-4 mb-4">
                        <div>
                             <div class="flex items-center gap-2 mb-2">
                                <span class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2 py-1 rounded-md border border-indigo-100">
                                    {{ $rfq->rfq_number ?? 'RFQ-####' }}
                                </span>
                                @if($rfq->status === 'open')
                                    <span class="bg-emerald-50 text-emerald-600 text-xs font-bold px-2 py-1 rounded-md border border-emerald-100 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Open
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-500 text-xs font-bold px-2 py-1 rounded-md border border-slate-200">
                                        {{ ucfirst($rfq->status) }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="text-lg font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                                {{ $rfq->title }}
                            </h4>
                            <p class="text-slate-500 text-sm mt-1 line-clamp-2">{{ $rfq->description ?? 'No description provided.' }}</p>
                        </div>
                         <div class="text-right shrink-0">
                             <div class="text-sm text-slate-400 mb-1">Est. Budget</div>
                             <div class="text-lg font-bold text-slate-800">
                                {{ $rfq->budget ? 'Rp '.number_format($rfq->budget, 0, ',', '.') : 'TBD' }}
                             </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-100">
                         <div class="flex items-center gap-4 text-sm text-slate-500">
                            <span class="flex items-center gap-1.5" title="Submission Deadline">
                                <i class="far fa-calendar-alt text-slate-400"></i>
                                {{ $rfq->end_date ? \Carbon\Carbon::parse($rfq->end_date)->format('d M Y') : 'N/A' }}
                            </span>
                            @php
                                $daysLeft = $rfq->end_date ? \Carbon\Carbon::now()->diffInDays($rfq->end_date, false) : 0;
                            @endphp
                            <span class="flex items-center gap-1.5 {{ $daysLeft < 3 ? 'text-amber-500 font-medium' : '' }}">
                                <i class="far fa-clock {{ $daysLeft < 3 ? 'text-amber-500' : 'text-slate-400' }}"></i>
                                {{ $daysLeft > 0 ? $daysLeft . ' Days Left' : 'Closed' }}
                            </span>
                        </div>
                        <div class="flex gap-2 w-full sm:w-auto">
                            <a href="{{ route('procurement.rfq.show', $rfq->id) }}" class="flex-1 sm:flex-none px-3 py-1.5 bg-white border border-slate-200 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-50 hover:text-indigo-600 transition-colors text-center">
                                View Details
                            </a>
                            <a href="{{ route('procurement.rfq.show', $rfq->id) }}" class="flex-1 sm:flex-none px-3 py-1.5 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm text-center">
                                Place Bid
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                 <div class="bg-white rounded-xl p-8 border border-slate-200 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                        <i class="fas fa-inbox text-2xl"></i>
                    </div>
                    <h3 class="text-slate-800 font-bold">No Open Opportunities</h3>
                    <p class="text-slate-500 text-sm mt-1">Check back later for new Request for Quotations.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Recent Documents & Activity -->
        <div class="space-y-6">
            <h3 class="text-lg font-bold text-slate-800">Recent Documents</h3>
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-100">
                    @forelse($data['recent_documents'] ?? [] as $doc)
                    <div class="p-4 hover:bg-slate-50 transition-colors flex items-center gap-3 group cursor-pointer">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 border border-blue-100 group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="text-sm font-bold text-slate-800 truncate group-hover:text-blue-600 transition-colors">{{ $doc->name ?? 'Contract Document' }}</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Uploaded {{ $doc->created_at ? $doc->created_at->diffForHumans() : 'recently' }}</p>
                        </div>
                        <button class="text-slate-300 hover:text-blue-600 transition-colors">
                            <i class="fas fa-download"></i>
                        </button>
                    </div>
                    @empty
                    <div class="p-6 text-center">
                        <p class="text-sm text-slate-400 italic">No recent documents found.</p>
                    </div>
                    @endforelse
                </div>
                <div class="p-3 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="#" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 uppercase tracking-wide">View All Documents</a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-indigo-900 rounded-xl p-6 text-white relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl -mr-10 -mt-10"></div>
                <h4 class="font-bold text-lg mb-2 relative z-10">Need Help?</h4>
                <p class="text-indigo-200 text-sm mb-4 relative z-10">Contact our procurement support team for assistance with bids or contracts.</p>
                <div class="flex gap-2 relative z-10">
                    <button class="flex-1 px-3 py-2 bg-white text-indigo-900 text-sm font-bold rounded-lg hover:bg-indigo-50 transition-colors">
                        Support
                    </button>
                    <button class="flex-1 px-3 py-2 bg-indigo-800 text-white text-sm font-bold rounded-lg hover:bg-indigo-700 transition-colors">
                        FAQ
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
