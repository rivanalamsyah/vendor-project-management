@extends('layouts.app')

@section('title', 'Financial Management')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Financial Module</h1>
        <p class="mt-1 text-slate-500">Manage invoices, payments, and financial reporting.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in-up">
        {{-- Invoices Card --}}
        <a href="{{ route('invoices.index') }}" class="group block bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:border-indigo-300 hover:shadow-md transition-all">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-file-invoice-dollar text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Invoices</h3>
            <p class="text-sm text-slate-500">Manage vendor invoices, track status, and approval workflows.</p>
        </a>

        {{-- Payments Card --}}
        <a href="{{ route('financial.payments.index') }}" class="group block bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:border-emerald-300 hover:shadow-md transition-all">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i class="fas fa-money-check-alt text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Payments</h3>
            <p class="text-sm text-slate-500">Process outgoing payments, view transaction value, and history.</p>
        </a>

         {{-- Reports Card --}}
        <a href="{{ route('financial.reports') }}" class="group block bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:border-amber-300 hover:shadow-md transition-all">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fas fa-chart-pie text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Reports</h3>
            <p class="text-sm text-slate-500">Generate financial summaries and budget vs actual analysis.</p>
        </a>
    </div>
@endsection
