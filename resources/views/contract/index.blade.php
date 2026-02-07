@extends('layouts.app')

@section('title', 'Contract Management')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Contract Management</h1>
            <p class="mt-1 text-slate-500">Repository of all vendor contracts and agreements.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search Contracts..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-filter text-slate-400"></i> <span class="hidden sm:inline">Filter</span>
            </button>
            @can('create', App\Models\Contract::class)
            <a href="{{ route('contracts.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-file-signature"></i> Draft Contract
            </a>
            @endcan
        </div>
    </div>

    {{-- Contract Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 animate-fade-in-up delay-200">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                 <i class="fas fa-file-contract"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Active</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $activeContracts }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                 <i class="fas fa-dollar-sign"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Value Managed</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                 <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Expiring Soon</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $expiringSoon }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
             <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                 <i class="fas fa-signature"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Drafts/Pending</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $pendingSign }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-300">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Contract ID</th>
                        <th class="px-6 py-4 tracking-wider">Title</th>
                        <th class="px-6 py-4 tracking-wider">Vendor</th>
                        <th class="px-6 py-4 tracking-wider">Timeline</th>
                        <th class="px-6 py-4 tracking-wider">Value</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                        <th class="px-6 py-4 tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($contracts as $contract)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td class="px-6 py-4 font-mono text-xs font-semibold text-indigo-600">{{ $contract->contract_number }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('contracts.show', $contract->id) }}" class="font-bold text-slate-800 hover:text-indigo-600 transition-colors">{{ $contract->title }}</a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                    {{ substr($contract->vendor->name ?? '?', 0, 1) }}
                                </div>
                                <span class="text-slate-600">{{ $contract->vendor->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col text-xs">
                                <span class="text-slate-900 font-medium">{{ \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') }}</span>
                                <span class="text-slate-400">to {{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('M d, Y') : 'Indefinite' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900">Rp {{ number_format($contract->value, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = match($contract->status) {
                                    'active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'draft' => 'bg-slate-50 text-slate-600 border-slate-100',
                                    'expiring' => 'bg-amber-50 text-amber-600 border-amber-100',
                                    'expired' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    'terminated' => 'bg-red-50 text-red-600 border-red-100',
                                    default => 'bg-slate-50 text-slate-600 border-slate-100'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClasses }} capitalize">
                                {{ $contract->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                             <div class="flex justify-end gap-2">
                                @can('view', $contract)
                                <a href="{{ route('contracts.show', $contract->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="View">
                                     <i class="fas fa-eye"></i>
                                </a>
                                @endcan

                                @can('update', $contract)
                                <a href="{{ route('contracts.edit', $contract->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="Edit">
                                     <i class="fas fa-edit"></i>
                                </a>
                                @endcan

                                @can('delete', $contract)
                                <form action="{{ route('contracts.destroy', $contract->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                             <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-file-contract text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-lg font-medium text-slate-900">No contracts found</p>
                                <p class="text-sm">Create a new draft to get started.</p>
                             </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
         <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
           {{ $contracts->links() }}
        </div>
    </div>
@endsection
