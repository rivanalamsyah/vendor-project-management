@extends('layouts.app')

@section('title', 'Bid Management')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Bid Management</h1>
        <p class="mt-1 text-slate-500">Manage incoming bids from vendors.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
        <div class="px-6 py-8 text-center text-slate-500">
             <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-gavel text-2xl text-slate-300"></i>
            </div>
            <p class="text-lg font-medium text-slate-900">No active bids found</p>
            <p class="text-sm">Bids submitted by vendors will appear here.</p>
        </div>
    </div>
@endsection
