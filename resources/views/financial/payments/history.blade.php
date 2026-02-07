@extends('layouts.app')

@section('title', 'Payment History')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Payment History</h1>
            <p class="mt-1 text-slate-500">Track all outgoing transactions and settlements.</p>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
             <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                 <i class="fas fa-file-csv text-emerald-500"></i> Export CSV
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Transaction ID</th>
                        <th class="px-6 py-4 tracking-wider">Invoice Ref</th>
                        <th class="px-6 py-4 tracking-wider">Vendor</th>
                        <th class="px-6 py-4 tracking-wider">Payment Date</th>
                        <th class="px-6 py-4 tracking-wider">Method</th>
                        <th class="px-6 py-4 tracking-wider text-right">Amount</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $pay)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $pay->reference_number }}</td>
                        <td class="px-6 py-4 font-medium text-indigo-600 hover:text-indigo-800 cursor-pointer transition-colors">{{ $pay->invoice?->invoice_number ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-900 font-semibold">{{ $pay->vendor->name ?? 'Unknown Vendor' }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $pay->payment_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-slate-500"><i class="fas fa-university mr-2 text-slate-400"></i> {{ $pay->method }}</td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                             @php
                                $badgeClass = match($pay->status) {
                                    'completed' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                    'pending' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                    'failed' => 'bg-rose-50 text-rose-700 border border-rose-100',
                                    'cancelled' => 'bg-slate-50 text-slate-700 border border-slate-100',
                                    default => 'bg-slate-50 text-slate-700 border border-slate-100',
                                };
                                $iconClass = match($pay->status) {
                                    'completed' => 'fas fa-check-circle',
                                    'pending' => 'fas fa-clock',
                                    'failed' => 'fas fa-times-circle',
                                    default => 'fas fa-circle',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                <i class="{{ $iconClass }} mr-1"></i> {{ ucfirst($pay->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                            <i class="fas fa-inbox text-4xl mb-3 text-slate-300"></i>
                            <p>No payment history found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
         <div class="px-6 py-4 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-slate-50/50">
             <span class="text-sm text-slate-500">Total processed this month: <strong class="text-slate-900 font-bold">Rp {{ number_format($totalProcessed, 0, ',', '.') }}</strong></span>
            <div class="flex gap-2">
                <button class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-400 cursor-not-allowed" disabled>Previous</button>
                <button class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-400 cursor-not-allowed" disabled>Next</button>
            </div>
        </div>
    </div>
@endsection
