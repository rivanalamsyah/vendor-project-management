@extends('layouts.app')

@section('title', 'Vendor Management')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Vendor Management</h1>
            <p class="mt-1 text-slate-500">Oversee and manage your organization's verified vendors.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search Vendors..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-filter text-slate-400"></i> <span class="hidden sm:inline">Filter</span>
            </button>
            @can('create', App\Models\Vendor::class)
            <a href="{{ route('vendors.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> Add New Vendor
            </a>
            @endcan
        </div>
    </div>

    @if($vendors->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 bg-white border border-slate-200 border-dashed rounded-3xl animate-fade-in-up">
            <div class="w-20 h-20 mb-6 bg-indigo-50 rounded-full flex items-center justify-center">
                <i class="fas fa-store text-3xl text-indigo-400"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">No Vendors Found</h3>
            <p class="text-slate-500 mb-6 text-center max-w-xs">Start building your supply chain by adding your first vendor.</p>
            <a href="{{ route('vendors.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm">
                Add Vendor
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($vendors as $vendor)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full animate-fade-in-up" style="animation-delay: {{ $loop->index * 50 }}ms">
                
                <div class="flex justify-between items-start mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-indigo-500/20">
                        @if($vendor->logo)
                            <img src="{{ $vendor->logo }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover rounded-2xl">
                        @else
                            {{ substr($vendor->name, 0, 1) }}
                        @endif
                    </div>
                    @php
                        $statusClasses = match($vendor->status) {
                            'active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                            'suspended' => 'bg-rose-50 text-rose-600 border-rose-100',
                            'blacklisted' => 'bg-slate-900 text-slate-200 border-slate-700',
                            'inactive' => 'bg-slate-50 text-slate-600 border-slate-100',
                             default => 'bg-slate-50 text-slate-600 border-slate-100'
                        };
                    @endphp
                    <div class="flex flex-col items-end gap-2">
                         <span class="py-1 px-3 rounded-full text-[10px] uppercase tracking-wider font-bold border {{ $statusClasses }}">
                            {{ $vendor->status }}
                        </span>
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            <span class="font-bold text-slate-700">{{ number_format($vendor->rating, 1) }}</span>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 flex-1">
                    <h3 class="text-lg font-bold text-slate-900 mb-1 leading-tight group-hover:text-indigo-600 transition-colors">
                        <a href="{{ route('vendors.show', $vendor->id) }}" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            {{ $vendor->name }}
                        </a>
                    </h3>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-2">{{ $vendor->category }}</p>
                    <p class="text-sm text-slate-500 line-clamp-2">ID: VND-{{ str_pad($vendor->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="pt-4 border-t border-slate-100 mt-auto">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500">Total Contract Value</span>
                        <span class="font-bold text-slate-900 animate-pulse-slow">Rp {{ number_format($vendor->contracts->sum('value') ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex gap-2 mt-4 z-10 relative">
                        <a href="{{ route('vendors.show', $vendor->id) }}" class="flex-1 py-2 text-center text-xs font-semibold rounded-lg bg-slate-50 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 border border-slate-200 transition-colors">View Profile</a>
                        @can('update', $vendor)
                        <a href="{{ route('vendors.edit', $vendor->id) }}" class="w-8 flex items-center justify-center rounded-lg bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-600 border border-slate-200 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $vendors->links() }}
        </div>
    @endif
@endsection
