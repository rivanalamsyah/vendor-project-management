@extends('layouts.app')

@section('title', 'Financial Analytics')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="animate-fade-in-up">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Financial Intelligence</h1>
        <p class="mt-1 text-slate-500">Advanced spend analysis, forecasting, and budget tracking.</p>
    </div>
    <div class="flex gap-3 animate-fade-in-up delay-100">
         <select class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 focus:outline-none shadow-sm">
            <option>Fiscal Year 2024</option>
            <option>Fiscal Year 2023</option>
        </select>
        <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
            <i class="fas fa-download text-slate-400"></i> Export
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 animate-fade-in-up delay-200">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-slate-800 mb-6">Cash Flow Forecast</h3>
        <div class="h-72 relative">
            <canvas id="cashForecastChart"></canvas>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-slate-800 mb-6">Spend Allocation</h3>
         <div class="h-64 relative flex items-center justify-center">
            <canvas id="allocationChart"></canvas>
        </div>
         <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-slate-500">
            <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-indigo-500"></span> Operations</div>
            <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Marketing</div>
             <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Infrastructure</div>
             <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span> R&D</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in-up delay-300">
    <!-- Metric Cards -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-arrow-trend-up"></i>
            </div>
            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">+12.5%</span>
        </div>
        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Revenue Growth</p>
        <h3 class="text-2xl font-bold text-slate-900 mt-1">12.5%</h3>
    </div>

     <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                <i class="fas fa-coins"></i>
            </div>
             <span class="text-xs font-bold text-slate-500 bg-slate-50 px-2 py-1 rounded">Avg</span>
        </div>
        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Burn Rate</p>
        <h3 class="text-2xl font-bold text-slate-900 mt-1">$42k<span class="text-sm font-medium text-slate-400">/mo</span></h3>
    </div>

     <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Liquidity</p>
        <h3 class="text-2xl font-bold text-slate-900 mt-1">$850k</h3>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                <i class="fas fa-file-invoice"></i>
            </div>
            <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded">8 Pending</span>
        </div>
        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Payables</p>
        <h3 class="text-2xl font-bold text-slate-900 mt-1">$124k</h3>
    </div>
</div>

{{-- Analytics Table --}}
<div class="mt-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-400">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800">Departmental ROI Analysis</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Department</th>
                    <th class="px-6 py-4">Allocated Budget</th>
                    <th class="px-6 py-4">Actual Spend</th>
                    <th class="px-6 py-4">Variance</th>
                    <th class="px-6 py-4">ROI Est.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-bold text-slate-800">Engineering</td>
                    <td class="px-6 py-4 text-slate-600">$500,000</td>
                    <td class="px-6 py-4 text-slate-600">$485,200</td>
                    <td class="px-6 py-4 text-emerald-600 font-medium">- $14,800</td>
                    <td class="px-6 py-4 font-bold text-indigo-600">145%</td>
                </tr>
                 <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-bold text-slate-800">Marketing</td>
                    <td class="px-6 py-4 text-slate-600">$200,000</td>
                    <td class="px-6 py-4 text-slate-600">$210,500</td>
                    <td class="px-6 py-4 text-rose-600 font-medium">+ $10,500</td>
                    <td class="px-6 py-4 font-bold text-indigo-600">320%</td>
                </tr>
                 <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-bold text-slate-800">Operations</td>
                    <td class="px-6 py-4 text-slate-600">$350,000</td>
                    <td class="px-6 py-4 text-slate-600">$340,000</td>
                    <td class="px-6 py-4 text-emerald-600 font-medium">- $10,000</td>
                    <td class="px-6 py-4 font-bold text-indigo-600">--</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cash Flow Chart (Line)
        new Chart(document.getElementById('cashForecastChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                datasets: [{
                    label: 'Cash In',
                    data: [65000, 59000, 80000, 81000, 56000, 95000, 72000, 90000],
                    borderColor: '#10b981', // Emerald
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Cash Out',
                    data: [45000, 48000, 40000, 79000, 46000, 55000, 40000, 50000],
                    borderColor: '#ef4444', // Rose
                    backgroundColor: 'rgba(239, 68, 68, 0.05)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                         grid: { borderDash: [2, 4], color: '#f1f5f9' }
                    },
                     x: {
                         grid: { display: false }
                    }
                }
            }
        });

        // Allocation Chart (Doughnut)
        new Chart(document.getElementById('allocationChart'), {
            type: 'doughnut',
            data: {
                labels: ['Operations', 'Marketing', 'Infrastructure', 'R&D', 'Others'],
                datasets: [{
                    data: [35, 20, 25, 15, 5],
                    backgroundColor: [
                        '#6366f1', // Indigo
                        '#a855f7', // Purple
                        '#10b981', // Emerald
                        '#f59e0b', // Amber
                        '#cbd5e1'  // Slate
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
