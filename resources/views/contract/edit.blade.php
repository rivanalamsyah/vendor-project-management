@extends('layouts.app')

@section('title', 'Edit Contract')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('contracts.index') }}" class="hover:text-indigo-600 transition-colors">Contracts</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit Contract</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit: {{ $contract->contract_number }}</h1>
        <p class="mt-1 text-slate-500">Update contract details and terms.</p>
    </div>

    <form action="{{ route('contracts.update', $contract->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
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
                            <input type="text" name="title" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $contract->title }}" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="vendor_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Vendor</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $contract->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Project <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="project_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Project</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" {{ $contract->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Type</label>
                                <div class="relative">
                                    <select name="type" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="lease" {{ $contract->type == 'lease' ? 'selected' : '' }}>Lease</option>
                                        <option value="service" {{ $contract->type == 'service' ? 'selected' : '' }}>Service</option>
                                        <option value="supply" {{ $contract->type == 'supply' ? 'selected' : '' }}>Supply</option>
                                        <option value="nda" {{ $contract->type == 'nda' ? 'selected' : '' }}>NDA</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                         </div>
                        
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">{{ $contract->description }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-file-pdf text-indigo-500"></i> Document
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 p-4 border border-slate-200 bg-slate-50 rounded-xl mb-6">
                            <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-rose-500 shadow-sm">
                                <i class="fas fa-file-pdf text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-slate-800">Valid_Lease_Agreement_Final.pdf</p>
                                <p class="text-xs text-slate-500">Uploaded 3 days ago</p>
                            </div>
                            <button type="button" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Replace</button>
                        </div>
                        
                        <label class="block text-sm font-medium text-slate-700 mb-3">Upload New Version (Optional)</label>
                        <input type="file" name="replacement_file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 rounded-lg border border-slate-200 cursor-pointer">
                    </div>
                </div>
            </div>

            <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-toggle-on text-indigo-500"></i> Terms & Status
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                         <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="draft" {{ $contract->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="active" {{ $contract->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="expired" {{ $contract->status == 'expired' ? 'selected' : '' }}>Expired</option>
                                        <option value="terminated" {{ $contract->status == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                        </div>

                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date</label>
                            <input type="date" name="start_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $contract->start_date }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date</label>
                            <input type="date" name="end_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $contract->end_date }}">
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Value ($)</label>
                            <input type="number" name="value" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $contract->value }}">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Update Contract
                    </button>
                    <a href="{{ route('contracts.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
