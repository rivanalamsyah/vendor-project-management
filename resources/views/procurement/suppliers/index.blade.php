@extends('layouts.app')

@section('title', 'Supplier Relationship')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Supplier Relationship Management</h1>
            <p class="mt-1 text-slate-500">Monitor supplier performance, risk assessments, and compliance.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                 <i class="fas fa-download text-slate-400"></i> Export Report
            </button>
        </div>
    </div>

    {{-- Performance Score Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fade-in-up delay-200">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-500/20">
            <h3 class="text-indigo-100 font-medium mb-1">Avg. Supplier Score</h3>
            <div class="flex items-end gap-2 mb-4">
                <span class="text-4xl font-bold">8.4</span>
                <span class="text-indigo-200 mb-1">/ 10</span>
            </div>
            <div class="w-full bg-black/20 rounded-full h-1.5">
                <div class="bg-white/80 h-1.5 rounded-full" style="width: 84%"></div>
            </div>
            <p class="text-xs text-indigo-100 mt-3 flex items-center gap-1">
                <i class="fas fa-arrow-up"></i> +2.1% from last quarter
            </p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <h3 class="text-slate-500 font-medium mb-1">Compliance Rate</h3>
                     <span class="text-3xl font-bold text-slate-900">92%</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fas fa-check-shield text-xl"></i>
                </div>
             </div>
             <p class="text-sm text-slate-500">Vendors meeting core compliance standards.</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
             <div class="flex justify-between items-start mb-4">
                <div>
                     <h3 class="text-slate-500 font-medium mb-1">Risk Alerts</h3>
                     <span class="text-3xl font-bold text-slate-900">3</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
             </div>
             <p class="text-sm text-slate-500">Critical supplier risks requiring attention.</p>
        </div>
    </div>

    {{-- Supplier List / Performance --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-300">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="font-bold text-slate-800">Supplier Performance Matrix</h3>
            <div class="flex gap-2">
                 <select class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none">
                    <option>All Categories</option>
                    <option>IT Services</option>
                    <option>Hardware</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Supplier</th>
                        <th class="px-6 py-4 tracking-wider">Category</th>
                        <th class="px-6 py-4 tracking-wider">Performance Score</th>
                        <th class="px-6 py-4 tracking-wider">Risk Level</th>
                        <th class="px-6 py-4 tracking-wider text-right">Last Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $supplier->name }}</td>
                             <td class="px-6 py-4">{{ $supplier->category ?? 'General' }}</td>
                             <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-indigo-600">{{ number_format($supplier->rating ?? 0, 1) }}</span>
                                    <div class="w-24 bg-slate-100 rounded-full h-1.5">
                                        <div class="bg-indigo-500 h-1.5 rounded-full" style="width: {{ ($supplier->rating ?? 0) * 10 }}%"></div>
                                    </div>
                                </div>
                             </td>
                             <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">Low</span>
                             </td>
                             <td class="px-6 py-4 text-right">
                                 {{ $supplier->updated_at->format('M d, Y') }}
                             </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">No supplier data available.</td>
                        </tr>
                        @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
