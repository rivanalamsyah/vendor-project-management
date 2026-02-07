@extends('layouts.app')

@section('title', 'Draft Contract')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('contracts.index') }}" class="hover:text-indigo-600 transition-colors">Contracts</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">New Draft</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Draft New Contract</h1>
        <p class="mt-1 text-slate-500">Create a new agreement or upload an existing contract.</p>
    </div>

    <form action="{{ route('contracts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-file-contract text-indigo-500"></i> Agreement Details
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Title <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g., Annual IT Support Agreement 2024" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Project <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="project_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Associated Project</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="vendor_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Vendor</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Number <span class="text-rose-500">*</span></label>
                                <input type="text" name="contract_number" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="CTR-YYYY-XXX" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Type</label>
                                <div class="relative">
                                    <select name="type" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="service" selected>Service Agreement</option>
                                        <option value="nda">NDA</option>
                                        <option value="purchase">Purchase Order</option>
                                        <option value="lease">Lease Agreement</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Description / Scope of Work</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Briefly describe the purpose of this contract..."></textarea>
                        </div>
                        
                         <input type="hidden" name="status" value="draft">
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-edit text-indigo-500"></i> Contract Structure
                        </h3>
                         <button type="button" class="px-3 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-lg text-xs font-medium hover:bg-slate-50 hover:border-indigo-300 transition-colors">
                            <i class="fas fa-magic mr-1"></i> Use Template
                        </button>
                    </div>
                    <div class="p-8">
                        <div class="border-2 border-dashed border-slate-200 rounded-xl py-12 flex flex-col items-center justify-center text-slate-400 hover:bg-slate-50 hover:border-indigo-400 transition-all cursor-pointer group">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <i class="fas fa-file-signature text-3xl text-indigo-300 group-hover:text-indigo-500 transition-colors"></i>
                            </div>
                            <p class="font-semibold text-slate-600">Open Contract Editor</p>
                            <p class="text-xs mt-1">Directly draft the contract terms here</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-indigo-500"></i> Terms & Value
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="start_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="end_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Value</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                                <input type="number" name="value" class="w-full pl-8 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="0.00">
                            </div>
                        </div>
                         <label class="flex items-center space-x-3 cursor-pointer group p-2 hover:bg-slate-50 rounded-lg transition-colors -ml-2">
                            <div class="relative flex items-center">
                                <input type="checkbox" name="auto_renew" class="peer h-4 w-4 cursor-pointer appearance-none rounded border border-slate-300 shadow-sm checked:border-indigo-500 checked:bg-indigo-500 hover:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200">
                                <i class="fas fa-check text-white text-[10px] absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-200 pointer-events-none"></i>
                            </div>
                            <span class="text-slate-600 text-sm font-medium group-hover:text-slate-900">Auto-renewal Clause</span>
                        </label>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-paperclip text-indigo-500"></i> Attachments
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 hover:border-indigo-400 transition-all cursor-pointer group relative">
                            <input type="file" name="files[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-2xl text-slate-400 mb-2 group-hover:text-indigo-500 transition-colors"></i>
                            <p class="text-xs text-slate-500">Appendices / Exhibits</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Save Draft
                    </button>
                    <a href="{{ route('contracts.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
