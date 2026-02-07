@extends('layouts.app')

@section('title', 'Project Details')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="animate-fade-in-up">
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('projects.index') }}" class="hover:text-indigo-600 transition-colors">Projects</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-slate-900 font-medium">{{ $project->project_number ?? 'PRJ-' . str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $project->name }}</h1>
        </div>
            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 bg-white border border-rose-200 text-rose-600 rounded-xl hover:bg-rose-50 hover:border-rose-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
             <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-cog text-slate-400"></i> Settings
            </button>
            <a href="{{ route('projects.edit', $project->id) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit Project
            </a>
        </div>
    </div>

    {{-- Tabs with Alpine --}}
    <div x-data="{ activeTab: 'overview' }" class="animate-fade-in-up delay-200">
        {{-- ... --}}

        {{-- Overview Tab --}}
        <div x-show="activeTab === 'overview'" x-transition.opacity.duration.300ms class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Stats --}}
                <div class="col-span-2 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- ... --}}

                        {{-- Budget Card --}}
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                             <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                                <i class="fas fa-wallet text-4xl text-indigo-500"></i>
                            </div>
                            <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Budget Used</p>
                            <div class="flex items-end gap-2 mt-1 relative z-10">
                                @php
                                    $budgetUsed = $project->contracts->sum('value') ?? 0;
                                    $budgetPercent = $project->budget > 0 ? ($budgetUsed / $project->budget) * 100 : 0;
                                @endphp
                                <span class="text-2xl font-bold text-slate-900">Rp {{ number_format($budgetUsed, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 mb-1 font-medium">of Rp {{ number_format($project->budget, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 mt-3 rounded-full overflow-hidden">
                                <div class="bg-indigo-500 h-1.5 rounded-full" style="width: {{ min($budgetPercent, 100) }}%"></div>
                            </div>
                        </div>



                         {{-- Time Card --}}
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                             <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                                <i class="fas fa-hourglass-half text-4xl text-amber-500"></i>
                            </div>
                            <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Time Remaining</p>
                            <div class="flex items-end gap-2 mt-1 relative z-10">
                                @php
                                    $daysRemaining = $project->end_date ? \Carbon\Carbon::now()->diffInDays($project->end_date, false) : 0;
                                @endphp
                                <span class="text-2xl font-bold text-slate-900">{{ max($daysRemaining, 0) }}</span>
                                <span class="text-xs text-slate-500 mb-1 font-medium">Days</span>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-3 font-medium flex items-center gap-1">
                                <i class="far fa-calendar text-slate-300"></i> Due {{ $project->end_date ? $project->end_date->format('M d, Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    {{-- Milestones --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-slate-800">Milestones</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                                    <tr>
                                        <th class="px-6 py-4 tracking-wider">Milestone Name</th>
                                        <th class="px-6 py-4 tracking-wider">Due Date</th>
                                        <th class="px-6 py-4 tracking-wider">Status</th>
                                        <th class="px-6 py-4 tracking-wider text-right">Weight</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($project->milestones as $milestone)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-2 h-2 rounded-full {{ $milestone->status == 'completed' ? 'bg-emerald-400' : 'bg-slate-300' }}"></div>
                                                <span class="font-medium text-slate-900 {{ $milestone->status == 'completed' ? 'line-through text-slate-400' : '' }}">{{ $milestone->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-500">{{ $milestone->due_date ? $milestone->due_date->format('M d, Y') : '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200 capitalize">
                                                {{ $milestone->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-slate-500">{{ $milestone->weight ?? 0 }}%</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-6 text-center text-slate-500 italic">No milestones defined.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Sidebar Info --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden text-center">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-bold text-slate-800">Project Manager</h3>
                        </div>
                        <div class="p-6">
                            <img class="inline-block h-16 w-16 rounded-full ring-4 ring-slate-50 mb-3" src="https://ui-avatars.com/api/?name={{ urlencode($project->projectManager->name ?? 'User') }}&background=6366f1&color=fff" alt=""/>
                            <h4 class="font-bold text-slate-900">{{ $project->projectManager->name ?? 'Unassigned' }}</h4>
                            <p class="text-xs text-slate-500">{{ $project->projectManager->email ?? '' }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-bold text-slate-800">Project Risks</h3>
                        </div>
                        <div class="divide-y divide-slate-100">
                             @forelse($project->risks as $risk)
                            <div class="p-4 hover:bg-slate-50 transition-colors">
                                <p class="text-sm font-bold text-slate-800">{{ $risk->title ?? 'Risk' }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-100">{{ $risk->impact ?? 'N/A' }} Impact</span>
                                    <span class="text-xs text-slate-500">Prob: {{ $risk->probability ?? 0 }}%</span>
                                </div>
                            </div>
                            @empty
                            <div class="p-4 text-center text-slate-500 text-sm italic">No risks identified.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gantt Tab (Placeholder) --}}
        <div x-show="activeTab === 'gantt'" x-transition.opacity.duration.300ms style="display: none;">
             <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-12 text-center text-slate-400">
                <i class="fas fa-chart-gantt text-4xl mb-4 text-slate-200"></i>
                <h3 class="text-lg font-medium text-slate-600 mb-1">Gantt Chart View</h3>
                <p>Timeline visualization will be implemented here.</p>
            </div>
        </div>

        {{-- Procurement Tab --}}
        <div x-show="activeTab === 'procurement'" x-transition.opacity.duration.300ms style="display: none;">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Procurement Activities</h3>
                    <a href="{{ route('procurement.rfq.create') }}" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition-colors">New RFQ</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-4 tracking-wider">Ref ID</th>
                                <th class="px-6 py-4 tracking-wider">Type</th>
                                <th class="px-6 py-4 tracking-wider">Title</th>
                                <th class="px-6 py-4 tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            {{-- RFQs --}}
                            @foreach($project->rfqs as $rfq)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-indigo-600 font-semibold">{{ $rfq->rfq_number ?? 'RFQ-'.$rfq->id }}</td>
                                <td class="px-6 py-4"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">RFQ</span></td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $rfq->title }}</td>
                                <td class="px-6 py-4"><span class="uppercase text-xs font-bold text-slate-500">{{ $rfq->status }}</span></td>
                            </tr>
                            @endforeach
                            {{-- Contracts --}}
                            @foreach($project->contracts as $contract)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-indigo-600 font-semibold">{{ $contract->contract_number ?? 'CTR-'.$contract->id }}</td>
                                <td class="px-6 py-4"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-50 text-purple-700 border border-purple-100">Contract</span></td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $contract->title }}</td>
                                <td class="px-6 py-4"><span class="uppercase text-xs font-bold text-slate-500">{{ $contract->status }}</span></td>
                            </tr>
                            @endforeach
                            @if($project->rfqs->isEmpty() && $project->contracts->isEmpty())
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">No procurement activities found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

         {{-- Financial Tab --}}
        <div x-show="activeTab === 'financials'" x-transition.opacity.duration.300ms style="display: none;">
             <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                 <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                     <h3 class="font-bold text-slate-800">Recent Invoices</h3>
                 </div>
                 <div class="overflow-x-auto">
                     <table class="w-full text-left text-sm text-slate-600">
                         <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                             <tr>
                                 <th class="px-6 py-3">Invoice #</th>
                                 <th class="px-6 py-3">Date</th>
                                 <th class="px-6 py-3">Amount</th>
                                 <th class="px-6 py-3">Status</th>
                             </tr>
                         </thead>
                         <tbody class="divide-y divide-slate-100">
                             @forelse($project->invoices as $invoice)
                             <tr class="hover:bg-slate-50/50">
                                 <td class="px-6 py-3 font-mono text-xs text-indigo-600">{{ $invoice->invoice_number }}</td>
                                 <td class="px-6 py-3 text-xs text-slate-500">{{ $invoice->created_at->format('M d, Y') }}</td>
                                 <td class="px-6 py-3 font-medium text-slate-900">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                 <td class="px-6 py-3">
                                     <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border capitalize bg-slate-100 text-slate-600">{{ $invoice->status }}</span>
                                 </td>
                             </tr>
                             @empty
                             <tr>
                                 <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">No invoices found.</td>
                             </tr>
                             @endforelse
                         </tbody>
                     </table>
                 </div>
             </div>
        </div>

    </div>
@endsection
