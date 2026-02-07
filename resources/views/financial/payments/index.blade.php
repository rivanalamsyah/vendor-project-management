@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Payment Processing</h1>
        <p class="mt-1 text-slate-500">View and process outgoing payments.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
        <div class="px-6 py-12 text-center text-slate-500">
             <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-money-check-alt text-2xl text-slate-300"></i>
            </div>
            <p class="text-lg font-medium text-slate-900">No pending payments</p>
            <p class="text-sm">All due invoices have been processed.</p>
             <div class="mt-6">
                <a href="{{ route('financial.payments.history') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm">
                    <i class="fas fa-history text-slate-400"></i> View History
                </a>
            </div>
        </div>
    </div>
@endsection
