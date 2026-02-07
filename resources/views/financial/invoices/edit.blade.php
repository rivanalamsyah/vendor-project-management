@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('invoices.index') }}" class="hover:text-indigo-600 transition-colors">Invoices</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit Invoice</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit: {{ $invoice->invoice_number }}</h1>
        <p class="mt-1 text-slate-500">Update invoice details and status.</p>
    </div>

    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
             {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-info-circle text-indigo-500"></i> General Information
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor</label>
                            <div class="relative">
                                <select name="vendor_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                    <option value="">Select Vendor</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ $invoice->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Project</label>
                            <div class="relative">
                                <select name="project_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                    <option value="">Select Project</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ $invoice->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                        <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Invoice Number</label>
                             <input type="text" name="invoice_number" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $invoice->invoice_number }}" required>
                        </div>
                         <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Reference</label>
                             <input type="number" name="contract_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $invoice->contract_id }}">
                        </div>
                    </div>
                </div>

                {{-- Line Items Placeholder --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                         <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-list-ol text-indigo-500"></i> Line Items
                        </h3>
                    </div>
                    <div class="p-0">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3">Description</th>
                                        <th class="px-6 py-3 w-24 text-center">Qty</th>
                                        <th class="px-6 py-3 w-32 text-right">Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                     {{-- Mock values --}}
                                    <tr>
                                        <td class="px-6 py-4"><input type="text" value="Server Rack Installation" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors"></td>
                                        <td class="px-6 py-4"><input type="number" value="1" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors"></td>
                                        <td class="px-6 py-4"><input type="number" value="12500" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-right focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-money-bill-wave text-indigo-500"></i> Payment Info
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                            <div class="relative">
                                <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                    <option value="pending" {{ $invoice->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $invoice->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                    <option value="cancelled" {{ $invoice->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Due Date</label>
                            <input type="date" name="due_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Total Amount ($)</label>
                            <input type="number" name="amount" step="0.01" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $invoice->amount }}" required>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                     <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                         <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('invoices.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
