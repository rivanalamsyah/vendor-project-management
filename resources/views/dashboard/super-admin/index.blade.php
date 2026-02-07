@extends('layouts.app')

@section('title', 'Executive Dashboard')

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Welcome back, {{ Auth::user()->name }} 👋</h1>
            <p class="text-slate-500 mt-1">Here's your enterprise overview for today.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('financial.reports.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm">
                <i class="fas fa-file-export"></i> Export Report
            </a>
            <a href="{{ route('projects.create') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm shadow-md">
                <i class="fas fa-plus"></i> New Project
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Users -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                    <i class="fas fa-arrow-up mr-1.5"></i> 12%
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Total Users</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['total_users'] ?? 0) }}</div>
        </div>

        <!-- Projects -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-violet-50 text-violet-600 group-hover:bg-violet-600 group-hover:text-white transition-colors">
                    <i class="fas fa-project-diagram text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                    <i class="fas fa-arrow-up mr-1.5"></i> 8%
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Active Projects</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['total_projects'] ?? 0) }}</div>
        </div>

        <!-- Vendors -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-building text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg border border-slate-200">
                    <i class="fas fa-minus mr-1.5"></i> 0%
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Total Vendors</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['total_vendors'] ?? 0) }}</div>
        </div>

        <!-- RFQs -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <i class="fas fa-file-invoice text-xl"></i>
                </div>
                <span class="flex items-center text-xs font-semibold text-rose-500 bg-rose-50 px-2 py-1 rounded-lg border border-rose-100">
                    <i class="fas fa-exclamation mr-1.5"></i> Pending
                </span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1">Open RFQs</h3>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($data['pending_rfqs'] ?? 0) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Main Chart Section -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Financial Overview</h3>
                    <p class="text-sm text-slate-400">Monthly revenue vs expenses</p>
                </div>
                <select class="form-select text-sm border-slate-200 rounded-lg text-slate-500 focus:ring-indigo-500">
                    <option>This Year</option>
                    <option>Last Year</option>
                </select>
            </div>
            
            <!-- Chart -->
            <div class="relative h-80 w-full bg-slate-50/50 rounded-xl border border-dashed border-slate-200 flex flex-col justify-center overflow-hidden p-4">
                 <canvas id="financialChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions & System Health -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl shadow-lg shadow-indigo-500/20 p-6 text-white relative overflow-hidden">
                <!-- Decorative BG -->
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-purple-500/20 rounded-full blur-xl"></div>

                <h3 class="text-lg font-bold mb-1 relative z-10">Quick Actions</h3>
                <p class="text-indigo-100 text-sm mb-6 relative z-10">Common shortcuts for daily tasks</p>

                <div class="grid grid-cols-2 gap-3 relative z-10">
                    <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/10 hover:bg-white/20 hover:scale-105 transition-all text-sm font-medium backdrop-blur-sm border border-white/5">
                        <i class="fas fa-user-plus mb-2 text-lg"></i>
                        Add User
                    </a>
                    <a href="{{ route('vendors.create') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/10 hover:bg-white/20 hover:scale-105 transition-all text-sm font-medium backdrop-blur-sm border border-white/5">
                        <i class="fas fa-store mb-2 text-lg"></i>
                        Add Vendor
                    </a>
                    <a href="{{ route('procurement.rfq.create') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/10 hover:bg-white/20 hover:scale-105 transition-all text-sm font-medium backdrop-blur-sm border border-white/5">
                        <i class="fas fa-file-signature mb-2 text-lg"></i>
                        New RFQ
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/10 hover:bg-white/20 hover:scale-105 transition-all text-sm font-medium backdrop-blur-sm border border-white/5">
                        <i class="fas fa-cog mb-2 text-lg"></i>
                        Settings
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                 <h3 class="text-lg font-bold text-slate-800 mb-4">Recent System Logs</h3>
                 <div class="space-y-4">
                      @forelse($data['recent_logs'] ?? [] as $log)
                      <div class="flex items-start gap-4">
                          <div class="flex-shrink-0 w-8 h-8 rounded-lg {{ $log->color ?? 'bg-indigo-100 text-indigo-600' }} flex items-center justify-center text-xs">
                              <i class="fas {{ $log->icon ?? 'fa-info-circle' }}"></i>
                          </div>
                          <div>
                              <p class="text-sm font-medium text-slate-700">{{ $log->action }}</p>
                              <p class="text-xs text-slate-400">{{ $log->user->name ?? 'System' }} • {{ $log->created_at->diffForHumans() }}</p>
                          </div>
                      </div>
                      @empty
                      <div class="text-center text-slate-500 text-sm py-4">No recent activity.</div>
                      @endforelse
                 </div>
                 <a href="#" class="block w-full mt-4 py-2 text-center text-sm text-indigo-600 font-medium hover:bg-indigo-50 rounded-lg transition-colors">
                     View All Activity
                 </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(!document.getElementById('financialChart')) return;
        
        const ctx = document.getElementById('financialChart').getContext('2d');
        
        // Gradients
        const gradientExpenses = ctx.createLinearGradient(0, 0, 0, 400);
        gradientExpenses.addColorStop(0, 'rgba(244, 63, 94, 0.2)');
        gradientExpenses.addColorStop(1, 'rgba(244, 63, 94, 0)');

        const gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
        gradientRevenue.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
        gradientRevenue.addColorStop(1, 'rgba(79, 70, 229, 0)');

        const financialData = @json($data['financial_chart'] ?? ['labels'=>[],'expenses'=>[],'revenue'=>[]]);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: financialData.labels,
                datasets: [
                    {
                        label: 'Expenses',
                        data: financialData.expenses,
                        borderColor: '#f43f5e', // Rose-500
                        backgroundColor: gradientExpenses,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f43f5e',
                    },
                    {
                        label: 'Revenue',
                        data: financialData.revenue,
                        borderColor: '#4f46e5', // Indigo-600
                        backgroundColor: gradientRevenue,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4f46e5',
                        hidden: true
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
                        labels: { usePointStyle: true, font: { family: "'Plus Jakarta Sans', sans-serif" } }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 10,
                        backgroundColor: '#1e293b',
                        callbacks: {
                            label: function(context) {
                                let val = context.parsed.y;
                                return context.dataset.label + ': ' + new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(val);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            callback: function(value) {
                                if (value >= 1000000000) return 'Rp ' + (value/1000000000).toFixed(1) + 'M';
                                if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(0) + 'Jt';
                                if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'K';
                                return value;
                            }
                        }
                    },
                    x: { grid: { display: false, drawBorder: false } }
                }
            }
        });
    });
</script>
@endpush
@endsection
