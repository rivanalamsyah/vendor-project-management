@extends('layouts.app')

@section('title', 'Contract Viewer')

@section('content')
    {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="animate-fade-in-up">
             <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('contracts.index') }}" class="hover:text-indigo-600 transition-colors">Contracts</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-slate-900 font-medium">{{ $contract->contract_number }}</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $contract->title }}</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100 capitalize">{{ $contract->status }}</span>
            </div>
        </div>
        <div class="flex gap-3 animate-fade-in-up delay-100">
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-history text-slate-400"></i> History
            </button>
            <button class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center gap-2">
                <i class="fas fa-file-download text-slate-400"></i> Download
            </button>
            <button class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-pen-nib"></i> Sign (Digital)
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in-up delay-200">
        {{-- Document Viewer --}}
        <div class="col-span-2 space-y-6">
            <div class="bg-slate-500/5 rounded-2xl border border-slate-200 shadow-sm overflow-hidden min-h-[800px] flex flex-col">
                <div class="px-4 py-3 bg-slate-100 border-b border-slate-200 flex justify-between items-center text-sm">
                    <div class="font-mono text-slate-600 font-medium flex items-center gap-2">
                        <i class="fas fa-file-pdf text-rose-500"></i> Valid_Lease_Agreement_Final_Signed.pdf
                    </div>
                    <div class="flex gap-3 text-slate-500">
                        <button class="hover:text-slate-900 transition-colors"><i class="fas fa-search-minus"></i></button>
                        <span class="text-xs font-bold bg-white px-2 py-0.5 rounded border border-slate-200">100%</span>
                        <button class="hover:text-slate-900 transition-colors"><i class="fas fa-search-plus"></i></button>
                    </div>
                </div>
                <div class="flex-1 bg-slate-200/50 relative p-8 md:p-12 overflow-y-auto">
                    {{-- Pseudo Document Paper --}}
                    <div class="max-w-3xl mx-auto bg-white shadow-lg p-12 min-h-[900px]">
                         <h2 class="text-2xl text-center font-serif font-bold uppercase underline mb-8 text-slate-900">Commercial Lease Agreement</h2>
                         
                         <div class="font-serif text-slate-800 leading-relaxed text-justify space-y-6">
                                 <strong>This Lease Agreement</strong> (the "Lease") is made and entered into on this <strong>{{ $contract->start_date ? $contract->start_date->format('jS \d\a\y \o\f F, Y') : 'TBD' }}</strong>, by and between <strong>{{ $contract->vendor->name ?? 'Vendor' }}</strong> ("Landlord") and <strong>{{ config('app.name', 'Manajemen Proyek Vendor') }}</strong> ("Tenant").
                             </p>

                             <h3 class="font-bold text-lg mt-6">1. PREMISES</h3>
                             <p>
                                 Landlord hereby leases to Tenant and Tenant accepts in its present condition the premises located at 123 Business Park, Suite 400 (the "Premises").
                             </p>

                             <h3 class="font-bold text-lg mt-6">2. TERM</h3>
                             <p>
                                 The term of this Lease shall commence on <strong>{{ $contract->start_date ? $contract->start_date->format('M d, Y') : 'TBD' }}</strong> (the "Commencement Date") and shall expire on <strong>{{ $contract->end_date ? $contract->end_date->format('M d, Y') : 'Indefinite' }}</strong>, unless sooner terminated pursuant to any provision hereof.
                             </p>

                             <h3 class="font-bold text-lg mt-6">3. RENT</h3>
                             <p>
                                 Tenant agrees to pay Landlord as Base Rent the sum of <strong>Rp {{ number_format($contract->value, 0, ',', '.') }}</strong>, payable in installments as agreed.
                             </p>
                             
                             <div class="h-32"></div> {{-- Spacer --}}

                             <div class="grid grid-cols-2 gap-12 mt-12 pt-12 border-t-2 border-slate-900">
                                 <div>
                                     <div class="border-b-2 border-slate-900 mb-2 h-16 relative">
                                         <span class="font-dancing-script text-3xl absolute bottom-2 left-4 text-blue-900 opacity-80 rotate-[-5deg]" style="font-family: 'Brush Script MT', cursive;">{{ $contract->vendor->contact_person ?? 'Vendor Signatory' }}</span>
                                     </div>
                                     <p class="text-xs uppercase font-bold tracking-wider">Signed by Vendor</p>
                                     <p class="text-sm font-semibold mt-1">{{ $contract->vendor->contact_person ?? 'Vendor Signatory' }}, {{ $contract->vendor->contact_position ?? 'Representative' }}</p>
                                     <p class="text-[10px] text-slate-500">{{ $contract->start_date ? $contract->start_date->format('M d, Y') : 'Pending' }}</p>
                                 </div>
                                 <div>
                                    <div class="border-b-2 border-slate-900 mb-2 h-16 relative">
                                          <span class="font-dancing-script text-3xl absolute bottom-2 left-4 text-blue-900 opacity-80 rotate-[-2deg]" style="font-family: 'Brush Script MT', cursive;">{{ Auth::user()->name }}</span>
                                    </div>
                                     <p class="text-xs uppercase font-bold tracking-wider">Signed by Tenant</p>
                                     <p class="text-sm font-semibold mt-1">{{ Auth::user()->name }}, {{ Auth::user()->role->name ?? 'Manager' }}</p>
                                     <p class="text-[10px] text-slate-500">{{ now()->format('M d, Y H:i A') }}</p>
                                 </div>
                             </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-info-circle text-indigo-500"></i> Key Information
                    </h3>
                </div>
                <div class="p-6">
                    <ul class="space-y-4 text-sm">
                        <li class="flex justify-between items-center pb-3 border-b border-slate-50">
                            <span class="text-slate-500">Vendor</span>
                            <span class="text-slate-900 font-bold text-right">{{ $contract->vendor->name ?? 'N/A' }}</span>
                        </li>
                        <li class="flex justify-between items-center pb-3 border-b border-slate-50">
                            <span class="text-slate-500">Effect. Date</span>
                            <span class="text-slate-900 font-semibold">{{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') : '-' }}</span>
                        </li>
                        <li class="flex justify-between items-center pb-3 border-b border-slate-50">
                            <span class="text-slate-500">Expiry Date</span>
                            <span class="text-slate-900 font-semibold">{{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('M d, Y') : 'Indefinite' }}</span>
                        </li>
                        <li class="flex justify-between items-center pb-3 border-b border-slate-50">
                            <span class="text-slate-500">Total Value</span>
                            <span class="text-emerald-600 font-bold font-mono">Rp {{ number_format($contract->value, 0, ',', '.') }}</span>
                        </li>
                         <li class="flex justify-between items-center">
                            <span class="text-slate-500">Payment Terms</span>
                            <span class="text-slate-900 font-semibold">Net 30</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                     <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-clipboard-check text-indigo-500"></i> Obligations
                    </h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @if(is_array($contract->scope_of_work))
                        @foreach($contract->scope_of_work as $scope)
                        <div class="p-4 hover:bg-slate-50 flex gap-3 items-start transition-colors">
                             <div class="mt-0.5"><i class="fas fa-check-circle text-emerald-500"></i></div>
                             <div>
                                 <p class="text-sm font-medium text-slate-900">{{ $scope }}</p>
                             </div>
                        </div>
                        @endforeach
                    @else
                        <div class="p-4 text-center text-slate-500 text-sm italic">See attached document for detailed obligations.</div>
                    @endif
                </div>
            </div>
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                  <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                     <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-history text-indigo-500"></i> Activity Log
                    </h3>
                </div>
                <div class="p-6">
                     <div class="relative pl-6 border-l-2 border-slate-100 space-y-6">
                        <div class="relative">
                            <span class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-white border-2 border-indigo-500"></span>
                            <p class="text-xs text-slate-400 font-medium mb-0.5">Today, 10:00 AM</p>
                            <p class="text-sm text-slate-700 font-medium">PDF downloaded by Auditor</p>
                        </div>
                        <div class="relative">
                            <span class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-slate-200 border-2 border-slate-300"></span>
                            <p class="text-xs text-slate-400 font-medium mb-0.5">Jan 01, 2024</p>
                            <p class="text-sm text-slate-700">Contract Signed by Both Parties</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
