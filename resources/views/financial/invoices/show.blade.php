@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
    <style>
        @media print {
            @page { margin: 0.5cm; size: auto; }
            body { background: white; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            
            /* HIDE EVERYTHING ELSE */
            nav, header, footer, aside, .sidebar, .w-64, .border-r, .fixed, .z-50, .actions-bar, .no-print { 
                display: none !important; 
                width: 0 !important;
                height: 0 !important;
                opacity: 0 !important;
                visibility: hidden !important;
            }

            /* RESET MAIN LAYOUT */
            .main-content, main, .dashboard-container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                position: static !important;
                box-shadow: none !important;
                border: none !important;
                display: block !important;
            }

            /* INVOICE CONTAINER SPECIFIC */
            .print-container { 
                padding: 20px !important; 
                margin: 0 !important; 
                width: 100% !important;
                display: block !important;
            }

            /* GRID ADJUSTMENTS FOR PRINT */
            .grid { display: block !important; }
            .col-span-2 { width: 100% !important; }
            /* Hide the details sidebar in print to focus on the main invoice document */
            .space-y-6 > .bg-white { display: none !important; } 

            .print-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
            .print-logo { font-size: 24px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: 1px; }
            .print-title { font-size: 32px; font-weight: 900; color: #000; text-align: right; }
            
            .print-grid { display: flex !important; justify-content: space-between; margin-bottom: 30px; gap: 40px; }
            .print-grid > div { width: 48%; }
            
            .print-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
            .print-table th { background-color: #f0f0f0 !important; color: #000 !important; border-bottom: 2px solid #000; }
            .print-table td { border-bottom: 1px solid #ddd; }
            
            .print-total-section { display: flex; justify-content: flex-end; margin-top: 20px; }
            .print-total-box { width: 300px; }
            .print-row { display: flex; justify-content: space-between; padding: 5px 0; }
            .print-final-total { border-top: 2px solid #000; font-weight: bold; font-size: 16px; padding-top: 10px; color: #000 !important; }
            
            /* Typography */
            * { color: black !important; font-family: sans-serif !important; }
        }
    </style>

    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print actions-bar">
        <div class="animate-fade-in-up">
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('invoices.index') }}" class="hover:text-indigo-600 transition-colors">Invoices</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-slate-900 font-medium">#{{ $invoice->invoice_number }}</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $invoice->title }}</h1>
                 <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    @if($invoice->status === 'paid') bg-emerald-50 text-emerald-700 border border-emerald-100
                    @elseif($invoice->status === 'pending') bg-amber-50 text-amber-700 border border-amber-100
                    @elseif($invoice->status === 'approved') bg-blue-50 text-blue-700 border border-blue-100
                    @else bg-rose-50 text-rose-700 border border-rose-100 @endif">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
             @can('update', $invoice)
                <a href="{{ route('invoices.edit', $invoice) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                    <i class="fas fa-edit"></i> Edit Invoice
                </a>
            @endcan
             <button onclick="window.print()" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-print text-slate-400"></i> Print
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-200 print-container">
        <!-- Print Header (Visible only in Print) -->
        <div class="hidden print:flex print-header">
            <div>
                <div class="print-logo">PROCURMENT SYSTEM</div>
                <div class="text-sm text-slate-500 mt-2">
                    Jl. Jend. Sudirman No. 123<br>
                    Jakarta Selatan, 12190<br>
                    Indonesia
                </div>
            </div>
            <div class="text-right">
                <div class="print-title">INVOICE</div>
                <div class="text-slate-500 font-mono mt-1">#{{ $invoice->invoice_number }}</div>
            </div>
        </div>

        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center no-print">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-file-invoice text-indigo-500"></i> Invoice Details
            </h3>
            <span class="text-sm text-slate-500 font-mono">Issued: {{ $invoice->created_at->format('d M Y') }}</span>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12 mb-10 print-grid">
                 <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Bill To (Project)</span>
                    <h4 class="text-lg font-bold text-slate-800">{{ $invoice->project->name ?? 'N/A' }}</h4>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $invoice->project->location ?? 'Project Location Not Set' }}<br>
                        Managed by: {{ $invoice->project->manager->name ?? 'N/A' }}
                    </p>
                </div>
                <div class="md:text-right print:text-right">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pay To (Vendor)</span>
                    <h4 class="text-lg font-bold text-slate-800">{{ $invoice->vendor->name ?? 'N/A' }}</h4>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $invoice->vendor->address ?? 'Address Not Set' }}<br>
                        {{ $invoice->vendor->email ?? 'email@example.com' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10 p-6 bg-slate-50 rounded-xl border border-slate-100 print:bg-transparent print:border-none print:p-0 print:mb-8">
                <div>
                     <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Invoice Date</span>
                     <p class="font-semibold text-slate-800">{{ $invoice->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                     <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Due Date</span>
                     <p class="font-semibold {{ $invoice->status === 'overdue' ? 'text-rose-600' : 'text-slate-800' }}">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'Net 30' }}</p>
                </div>
                <div>
                     <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Reference</span>
                     <p class="font-semibold text-slate-800">{{ $invoice->contract->contract_number ?? 'N/A' }}</p>
                </div>
                <div class="md:text-right">
                     <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Status</span>
                     <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase
                        @if($invoice->status === 'paid') text-emerald-600 bg-emerald-100
                        @elseif($invoice->status === 'approved') text-blue-600 bg-blue-100
                        @elseif($invoice->status === 'pending') text-amber-600 bg-amber-100
                        @else text-rose-600 bg-rose-100 @endif">
                        {{ $invoice->status }}
                    </span>
                </div>
            </div>

            <!-- Invoice Items Table -->
            <div class="overflow-x-auto mb-8">
                <table class="w-full text-left text-sm text-slate-600 print-table">
                    <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500 print:bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 pl-6">Description</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Unit Price</th>
                            <th class="px-4 py-3 text-right pr-6">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                         {{-- Note: If you have real items, loop here. Using dynamic total for now based on main amount --}}
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-4 pl-6 font-medium text-slate-800">
                                {{ $invoice->title }}
                                <div class="text-xs text-slate-400 font-normal mt-0.5">{{ $invoice->notes ?? 'Services rendered as per contract agreement.' }}</div>
                            </td>
                            <td class="px-4 py-4 text-center font-mono">1</td>
                            <td class="px-4 py-4 text-right font-mono">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 pr-6 text-right font-mono font-bold text-slate-900">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Totals Section -->
            <div class="flex justify-end print-total-section">
                <div class="w-full md:w-1/3 print-total-box space-y-3">
                    <div class="flex justify-between text-sm text-slate-500 print-row">
                        <span>Subtotal</span>
                        <span class="font-medium text-slate-700">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-500 print-row">
                        <span>Tax (10%)</span>
                        <span class="font-medium text-slate-700">Rp {{ number_format($invoice->amount * 0.10, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-slate-200 print-final-total">
                        <span class="text-base font-bold text-slate-800">Total Due</span>
                        <span class="text-xl font-bold text-indigo-600 print:text-black">Rp {{ number_format($invoice->amount * 1.10, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Footer for Print -->
            <div class="hidden print:block mt-16 text-center text-xs text-slate-400 border-t border-slate-100 pt-8">
                <p>Thank you for your business.</p>
                <p class="mt-1">Please direct any questions regarding this invoice to finance@procurement.com</p>
                <p class="mt-4 font-mono text-[10px] text-slate-300">Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
            </div>
        </div>
    </div>
@endsection
