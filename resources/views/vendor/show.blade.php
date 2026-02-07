@extends('layouts.app')

@section('title', 'Vendor Profile')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="flex items-center gap-4 animate-fade-in-up">
            <a href="{{ route('vendors.index') }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">TechFlow Solutions</h1>
                <div class="flex items-center gap-2 mt-1">
                    @php
                        $badgeClasses = match($vendor->status) {
                            'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                            'suspended' => 'bg-rose-50 text-rose-700 border-rose-100',
                            'blacklisted' => 'bg-slate-900 text-slate-100 border-slate-700',
                            default => 'bg-slate-50 text-slate-600 border-slate-100'
                        };
                        $iconClass = match($vendor->status) {
                            'active' => 'fas fa-check-circle',
                            'pending' => 'fas fa-clock',
                            'suspended' => 'fas fa-ban',
                            'blacklisted' => 'fas fa-skull-crossbones',
                            default => 'fas fa-circle'
                        };
                        $statusLabel = match($vendor->status) {
                            'active' => 'Verified Partner',
                            'pending' => 'Pending Verification',
                            'suspended' => 'Suspended',
                            'blacklisted' => 'Blacklisted',
                            default => ucfirst($vendor->status)
                        };
                    @endphp
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $badgeClasses }} border">
                        <i class="{{ $iconClass }} mr-1 text-[10px]"></i> {{ $statusLabel }}
                    </span>
                    <span class="text-slate-400 text-sm">|</span>
                    <span class="text-slate-500 text-sm font-mono">ID: V-889210</span>
                </div>
            </div>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
             <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-file-pdf text-rose-500"></i> Download Profile
            </button>
            <a href="{{ route('vendors.edit', 1) }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in-up delay-200">
        {{-- Left Sidebar --}}
        <div class="space-y-6">
            {{-- Vendor Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 text-center group hover:shadow-md transition-shadow duration-300">
                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 mx-auto mb-4 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-300">
                     <i class="fas fa-building text-4xl"></i>
                </div>
                <h2 class="text-xl font-bold text-slate-900 mb-1">TechFlow Solutions</h2>
                <div class="flex justify-center gap-1 text-amber-400 text-sm mb-6">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span class="text-slate-400 ml-1 font-medium">(4.8)</span>
                </div>

                <div class="grid grid-cols-1 gap-4 text-left">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                         <p class="text-xs uppercase font-bold text-slate-500 mb-1">Category</p>
                         <p class="font-semibold text-slate-800">Information Technology</p>
                    </div>
                     <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                         <p class="text-xs uppercase font-bold text-slate-500 mb-1">Experience</p>
                         <p class="font-semibold text-slate-800">12+ Years</p>
                    </div>
                     <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                         <p class="text-xs uppercase font-bold text-slate-500 mb-1">Primary Contact</p>
                         <div class="flex items-center gap-2">
                             <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">SJ</div>
                             <p class="font-semibold text-slate-800">Sarah Jenkins</p>
                         </div>
                    </div>
                     <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                         <p class="text-xs uppercase font-bold text-slate-500 mb-1">Email</p>
                         <a href="mailto:sarah@techflow.com" class="font-semibold text-indigo-600 hover:underline truncate block">sarah@techflow.com</a>
                    </div>
                </div>
            </div>

            {{-- Compliance Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                         <i class="fas fa-shield-check text-emerald-500"></i> Compliance Status
                    </h3>
                </div>
                <div class="divide-y divide-slate-100">
                     @forelse($vendor->documents as $doc)
                    <div class="px-6 py-3 flex items-center justify-between hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-700">{{ $doc->name ?? 'Document' }}</span>
                        <a href="{{ asset('storage/' . $doc->path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                    @empty
                     @foreach(['Business Tax', 'ISO 27001', 'Cyber Insurance', 'Anti-Bribery'] as $check)
                    <!-- Placeholder checklist item (Real documents not found) -->
                    <div class="px-6 py-3 flex items-center justify-between hover:bg-slate-50 transition-colors opacity-60">
                        <span class="text-sm font-medium text-slate-700">{{ $check }}</span>
                        <i class="fas fa-minus-circle text-slate-300" title="Not Uploaded"></i>
                    </div>
                    @endforeach
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-span-2 space-y-6">
            {{-- Tabs --}}
            <div class="p-1 bg-slate-100 rounded-xl inline-flex w-full mb-0 border border-slate-200">
                <button class="flex-1 px-4 py-2 bg-white text-slate-900 shadow-sm rounded-lg text-sm font-bold transition-all">Performance</button>
                <button class="flex-1 px-4 py-2 text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-lg text-sm font-medium transition-all">Projects</button>
                <button class="flex-1 px-4 py-2 text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-lg text-sm font-medium transition-all">Financials</button>
                <button class="flex-1 px-4 py-2 text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-lg text-sm font-medium transition-all">Documents</button>
            </div>

            {{-- Performance Chart --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-slate-800">Performance Trajectory</h3>
                    <select class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:outline-none">
                        <option>Last 12 Months</option>
                        <option>Last 6 Months</option>
                    </select>
                </div>
                <div class="h-64 flex items-center justify-center bg-slate-50 rounded-xl border border-dashed border-slate-200 text-slate-400">
                    {{-- Placeholder for Chart --}}
                    <div class="text-center">
                         <i class="fas fa-chart-area text-4xl mb-2 text-indigo-200"></i>
                         <p>Performance Chart Area</p>
                         <p class="text-xs">Score increased by 12% in Q4</p>
                    </div>
                     {{-- Canvas would go here --}}
                     <canvas id="vendorScoreChart" class="hidden"></canvas>
                </div>
            </div>

            {{-- Projects Table --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Current Engagements</h3>
                    <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View All History</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                         <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Project Name</th>
                                <th class="px-6 py-4">Contract Status</th>
                                <th class="px-6 py-4 text-right">Contract Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                             @forelse($vendor->contracts as $contract)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-800">{{ $contract->project->name ?? 'Unassigned Project' }}</td>
                                <td class="px-6 py-4">
                                     @php
                                        $statusClass = match($contract->status) {
                                            'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                            'draft' => 'bg-slate-50 text-slate-700 border-slate-100',
                                            'terminated' => 'bg-rose-50 text-rose-700 border-rose-100',
                                            'completed' => 'bg-blue-50 text-blue-700 border-blue-100',
                                            default => 'bg-slate-50 text-slate-700 border-slate-100',
                                        };
                                     @endphp
                                     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }} border uppercase">{{ $contract->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-slate-700">${{ number_format($contract->value ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-slate-500 italic">No active engagements found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
