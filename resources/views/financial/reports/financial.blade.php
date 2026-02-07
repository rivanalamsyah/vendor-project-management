@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="animate-fade-in-up">
             <h1 class="text-2xl font-bold tracking-tight text-slate-900">Financial Intelligence</h1>
            <p class="mt-1 text-slate-500">Comprehensive financial reporting, audit trails, and fiscal analysis.</p>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
            <button class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2" onclick="window.print()">
                <i class="fas fa-print"></i> Print Insight
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 animate-fade-in-up delay-200">
         <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative overflow-hidden">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <p class="text-slate-500 text-sm font-medium mb-1">Operational Cost</p>
                     <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($operationalCost, 0, ',', '.') }}</h3>
                </div>
                 <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
             </div>
             <div class="text-xs text-slate-400">Total operational spend YTD</div>
         </div>

         <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative overflow-hidden">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <p class="text-slate-500 text-sm font-medium mb-1">Net Profit Margin</p>
                     <h3 class="text-2xl font-bold text-slate-900">{{ $netProfitMargin }}%</h3>
                </div>
                 <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fas fa-percentage text-lg"></i>
                </div>
             </div>
             <p class="text-xs font-medium text-emerald-600 flex items-center gap-1">
                 <i class="fas fa-arrow-up"></i> (Est) Target Met
             </p>
         </div>

         <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative overflow-hidden">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <p class="text-slate-500 text-sm font-medium mb-1">Pending Payable</p>
                     <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($pendingPayable, 0, ',', '.') }}</h3>
                </div>
                 <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-hand-holding-usd text-lg"></i>
                </div>
             </div>
             <div class="text-xs text-slate-400">Outstanding invoices</div>
         </div>

         <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative overflow-hidden">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <p class="text-slate-500 text-sm font-medium mb-1">Audit Score</p>
                     <h3 class="text-2xl font-bold text-slate-900">{{ $auditScore }}/100</h3>
                </div>
                 <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-check-double text-lg"></i>
                </div>
             </div>
             <div class="text-xs text-slate-400">Compliance rating</div>
         </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8 animate-fade-in-up delay-300">
        <!-- Distribution Chart -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                 <h3 class="font-bold text-slate-800">Vendor Categories</h3>
            </div>
            <div class="p-6 relative h-80 flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Fiscal History -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
             <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                 <h3 class="font-bold text-slate-800">Fiscal Year Comparison</h3>
            </div>
            <div class="p-6 relative h-80">
                <canvas id="comparisonChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Audit Summary table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-400">
         <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Recent Completed Payments</h3>
            <a href="{{ route('financial.payments.history') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">View All</a>
        </div>
        <div class="overflow-x-auto">
             <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                         <th class="px-6 py-4 tracking-wider">Date</th>
                         <th class="px-6 py-4 tracking-wider">Reference</th>
                         <th class="px-6 py-4 tracking-wider">Vendor</th>
                         <th class="px-6 py-4 tracking-wider">Method</th>
                         <th class="px-6 py-4 tracking-wider text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentTransactions as $txn)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-slate-500">{{ $txn->payment_date->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-indigo-600">{{ $txn->reference_number }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $txn->vendor->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $txn->method }}</td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($txn->amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                     <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">No recent transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
             </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Category Chart (Doughnut)
        const categoryLabels = @json($chartLabels);
        const categoryData = @json($chartData);

        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: {
                labels: categoryLabels.length ? categoryLabels : ['No Data'],
                datasets: [{
                    data: categoryData.length ? categoryData : [1],
                    backgroundColor: ['#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e'],
                    hoverBackgroundColor: ['#4f46e5', '#7c3aed', '#9333ea', '#c026d3', '#db2777', '#e11d48'],
                    borderWidth: 0
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', 
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12
                            }
                        }
                    } 
                } 
            }
        });

        // Comparison Chart (Bar)
        new Chart(document.getElementById('comparisonChart'), {
            type: 'bar',
            data: {
                labels: ['2021', '2022', '2023', '2024'],
                datasets: [{
                    label: 'Projected',
                    data: [1.2, 1.4, 1.3, 1.5],
                    backgroundColor: '#e0e7ff',
                    hoverBackgroundColor: '#c7d2fe',
                    borderRadius: 8,
                    barPercentage: 0.6,
                }, {
                    label: 'Actual',
                    data: [1.1, 1.5, 1.2, 1.4],
                    backgroundColor: '#6366f1',
                    hoverBackgroundColor: '#4f46e5',
                    borderRadius: 8,
                    barPercentage: 0.6,
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    y: { 
                        display: false,
                        grid: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        align: 'end',
                        labels: {
                            boxWidth: 12,
                            usePointStyle: true,
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
