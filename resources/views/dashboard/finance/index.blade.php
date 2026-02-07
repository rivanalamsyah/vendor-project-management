@extends('layouts.app')

@section('title', 'Financial Dashboard')

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Financial Overview</h1>
            <p class="text-slate-500 mt-1">Real-time insights into cash flow, payables, and budget performance.</p>
        </div>
        <div class="flex flex-wrap gap-3">
             <a href="{{ route('financial.reports.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm group">
                <i class="fas fa-file-export text-slate-400 group-hover:text-slate-600 transition-colors"></i> 
                <span>Export Report</span>
            </a>
             <a href="{{ route('financial.payments.index') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm shadow-md">
                <i class="fas fa-plus"></i> 
                <span>Record Payment</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Disbursed -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute right-0 top-0 h-24 w-24 bg-emerald-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            
            <div class="relative z-10 flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-white border border-emerald-100 text-emerald-600 shadow-sm">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <span class="flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                    <i class="fas fa-arrow-up"></i> {{ $data['cash_balance_change'] ?? 0 }}%
                </span>
            </div>
            <div class="relative z-10">
                <h3 class="text-slate-500 text-sm font-semibold mb-1">Total Disbursed</h3>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">Rp {{ number_format($data['total_disbursed'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <!-- Pending Payables -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
             <div class="absolute right-0 top-0 h-24 w-24 bg-amber-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

            <div class="relative z-10 flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-white border border-amber-100 text-amber-600 shadow-sm">
                    <i class="fas fa-file-invoice-dollar text-xl"></i>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">
                    {{ $data['pending_payables_count'] ?? 0 }} Pending
                </span>
            </div>
            <div class="relative z-10">
                <h3 class="text-slate-500 text-sm font-semibold mb-1">Pending Payables</h3>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">Rp {{ number_format($data['pending_payables_amount'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Budget Variance -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute right-0 top-0 h-24 w-24 bg-indigo-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

            <div class="relative z-10 flex justify-between items-start mb-4">
                 <div class="p-3 rounded-xl bg-white border border-indigo-100 text-indigo-600 shadow-sm">
                    <i class="fas fa-chart-pie text-xl"></i>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg border border-indigo-100">On Track</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-slate-500 text-sm font-semibold mb-1">Budget Variance</h3>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">{{ $data['budget_variance'] ?? 0 }}%</div>
            </div>
        </div>

        <!-- Procurement Savings -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
             <div class="absolute right-0 top-0 h-24 w-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

            <div class="relative z-10 flex justify-between items-start mb-4">
                 <div class="p-3 rounded-xl bg-white border border-blue-100 text-blue-600 shadow-sm">
                    <i class="fas fa-piggy-bank text-xl"></i>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg border border-blue-100">YTD</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-slate-500 text-sm font-semibold mb-1">Total Savings</h3>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">Rp {{ number_format($data['procurement_savings'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Main Content & Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Cash Flow Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                 <div>
                     <h3 class="text-lg font-bold text-slate-800">Cash Flow Forecast</h3>
                     <p class="text-sm text-slate-400">Projected vs Actual Expenses</p>
                 </div>
                 <select class="form-select text-sm border-slate-200 rounded-lg text-slate-500 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50 hover:bg-white transition-colors cursor-pointer">
                     <option>This Fiscal Year</option>
                     <option>Previous Year</option>
                 </select>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="cashFlowChart"></canvas>
            </div>
        </div>

        <!-- Pending Approvals List -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6 flex flex-col h-full">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-800">Pending Approvals</h3>
                <span class="px-2 py-1 bg-rose-50 text-rose-600 text-xs font-bold rounded-md border border-rose-100">{{ count($data['pending_approvals'] ?? []) }} New</span>
            </div>
            
             <div class="flex-1 overflow-y-auto pr-2 space-y-4 max-h-[400px]">
                @forelse($data['pending_approvals'] ?? [] as $invoice)
                <div class="group p-4 bg-slate-50 border border-slate-100 rounded-xl hover:bg-white hover:border-indigo-100 hover:shadow-md transition-all duration-200 cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex flex-col">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-0.5">Invoice #{{ $invoice->invoice_number }}</span>
                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $invoice->vendor->name ?? 'Unknown Vendor' }}</h4>
                        </div>
                        <div class="text-right">
                             <span class="block text-sm font-bold text-slate-800">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-slate-200/50">
                        <span class="flex items-center gap-1.5 text-xs font-medium {{ $invoice->status == 'overdue' ? 'text-rose-500' : 'text-amber-600' }}">
                            <i class="far fa-clock"></i> Due {{ $invoice->due_date ? $invoice->due_date->format('M d') : 'N/A' }}
                        </span>
                        <span class="text-xs text-indigo-600 font-semibold group-hover:translate-x-1 transition-transform">
                            Review <i class="fas fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </div>
                @empty
                 <div class="flex flex-col items-center justify-center h-48 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mb-3 text-slate-400">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">All caught up!</p>
                    <p class="text-slate-400 text-xs">No invoices pending approval.</p>
                 </div>
                @endforelse
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('invoices.index') }}" class="flex items-center justify-center w-full py-2.5 bg-slate-50 text-slate-600 text-sm font-bold rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition-all">
                    View All Invoices
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('cashFlowChart').getContext('2d');
        
        // Gradient for Bar Chart
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.8)'); // Indigo 500
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.2)');

        const chartData = @json($data['cash_flow_chart'] ?? ['labels'=>[], 'expenses'=>[], 'revenue'=>[]]);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Cash Outflow',
                        data: chartData.expenses,
                        backgroundColor: gradient,
                        borderColor: '#6366f1',
                        borderWidth: 0,
                        borderRadius: 6,
                        barThickness: 24,
                        maxBarThickness: 32
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { usePointStyle: true, font: { family: "'Inter', sans-serif", size: 12 }, padding: 20 }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 13 },
                        bodyFont: { size: 13 },
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                let val = context.parsed.y;
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false },
                        border: { display: false },
                        ticks: {
                            font: { family: "'Inter', sans-serif", size: 11 },
                            color: '#64748b',
                            padding: 10,
                            callback: function(value) {
                                if (value >= 1000000000) return (value/1000000000).toFixed(1) + 'M';
                                if (value >= 1000000) return (value/1000000).toFixed(0) + 'Jt';
                                return value;
                            }
                        }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        border: { display: false },
                        ticks: {
                            font: { family: "'Inter', sans-serif", size: 11 },
                            color: '#64748b'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
