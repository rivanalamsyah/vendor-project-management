@extends('layouts.app')

@section('title', 'Register Vendor')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('vendors.index') }}" class="hover:text-indigo-600 transition-colors">Verified Vendors</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Register New Vendor</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Onboard New Supplier</h1>
        <p class="mt-1 text-slate-500">Add a new verified vendor to your procurement network.</p>
    </div>

    <form action="{{ route('vendors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-building text-indigo-500"></i> Company Information
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g. Global Tech Solutions" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Legal Entity Name</label>
                                <input type="text" name="company_name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g. Global Tech Solutions LLC">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Business Category <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Category</option>
                                        <option value="IT Services">IT Services</option>
                                        <option value="Logistics">Logistics</option>
                                        <option value="Construction">Construction</option>
                                        <option value="Consulting">Consulting</option>
                                        <option value="Hardware">Hardware Supply</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tax ID / NPWP</label>
                                <input type="text" name="tax_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Tax Identification Number">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Office Address</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Full business address"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Internal Notes</label>
                            <textarea name="notes" rows="2" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Additional notes about the vendor..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-id-card text-indigo-500"></i> Contact Information
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Official Email <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="info@vendor.com" required>
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Official Phone</label>
                                <input type="tel" name="phone" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="+1 (555) 000-0000">
                            </div>
                             <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                                <input type="url" name="website" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="https://">
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-4"></div>
                        <h4 class="text-sm font-bold text-slate-800 mb-4">Primary Contact Person</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                                <input type="text" name="contact_person" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g. John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Job Title</label>
                                <input type="text" name="contact_position" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g. Sales Manager">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Direct Email</label>
                                <input type="email" name="contact_email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="john@vendor.com">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Direct Phone</label>
                                <input type="tel" name="contact_phone" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Direct line">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
             <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-file-upload text-indigo-500"></i> Documents
                        </h3>
                    </div>
                    <div class="p-6">
                        <label class="block text-sm font-medium text-slate-700 mb-3">Business License / Certifications</label>
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:bg-slate-50 hover:border-indigo-400 transition-all cursor-pointer group">
                             <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                                <i class="fas fa-cloud-upload-alt text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-900">Click to upload or drag and drop</p>
                            <p class="text-xs text-slate-500 mt-1">PDF, DOCX up to 10MB</p>
                            <input type="file" name="documents[]" multiple class="hidden">
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="status" value="active">

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Register Vendor
                    </button>
                    <a href="{{ route('vendors.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
             </div>
        </div>
    </form>
@endsection
