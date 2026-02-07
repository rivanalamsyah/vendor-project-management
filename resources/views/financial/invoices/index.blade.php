@extends('layouts.app')

@section('title', 'Invoice Management')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Invoice Processing</h1>
            <p class="mt-1 text-slate-500">Manage accounts payable and receivable.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search Invoices..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-filter text-slate-400"></i> <span class="hidden sm:inline">Filter</span>
            </button>
            @can('create', App\Models\Invoice::class)
            <a href="{{ route('invoices.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> New Invoice
            </a>
            @endcan
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 animate-fade-in-up delay-200">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                 <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Payable</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">Rp {{ number_format($totalPayable, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
             <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                 <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Paid (Month)</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">Rp {{ number_format($paidMonth, 0, ',', '.') }}</p>
            </div>
        </div>
         <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
             <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                 <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Pending</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $pendingCount }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                 <i class="fas fa-exclamation-circle"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Overdue</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $overdueCount }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-300">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Invoice #</th>
                        <th class="px-6 py-4 tracking-wider">Vendor</th>
                        <th class="px-6 py-4 tracking-wider">Project</th>
                        <th class="px-6 py-4 tracking-wider">Amount</th>
                        <th class="px-6 py-4 tracking-wider">Issue Date</th>
                        <th class="px-6 py-4 tracking-wider">Due Date</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                        <th class="px-6 py-4 tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td class="px-6 py-4 font-mono text-xs font-semibold text-indigo-600">{{ $invoice->invoice_number }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $invoice->vendor->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $invoice->project->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-bold text-slate-900">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $invoice->created_at->format('Y-m-d') }}</td>
                         <td class="px-6 py-4 {{ $invoice->status == 'overdue' ? 'text-rose-600 font-bold' : 'text-slate-500' }}">{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = match($invoice->status) {
                                    'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                    'approved' => 'bg-blue-50 text-blue-600 border-blue-100',
                                    'overdue' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    'cancelled' => 'bg-slate-100 text-slate-500 border-slate-200',
                                    default => 'bg-slate-50 text-slate-600 border-slate-100'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClasses }} capitalize">
                                {{ $invoice->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                @can('view', $invoice)
                                <a href="{{ route('invoices.show', $invoice->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="View">
                                     <i class="fas fa-eye"></i>
                                </a>
                                @endcan
                                
                                @can('update', $invoice)
                                <a href="{{ route('invoices.edit', $invoice->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="Edit">
                                     <i class="fas fa-edit"></i>
                                </a>
                                @endcan

                                @can('delete', $invoice)
                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this invoice?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                             <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-file-invoice text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-lg font-medium text-slate-900">No invoices found</p>
                                <p class="text-sm">Create a new invoice to get started.</p>
                             </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $invoices->links() }}
        </div>
    </div>
@endsection
