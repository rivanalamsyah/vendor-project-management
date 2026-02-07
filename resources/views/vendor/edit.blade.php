@extends('layouts.app')

@section('title', 'Edit Vendor')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('vendors.index') }}" class="hover:text-indigo-600 transition-colors">Verified Vendors</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit Vendor</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Update Vendor: {{ $vendor->name }}</h1>
        <p class="mt-1 text-slate-500">Modify vendor information, contact details, and compliance data.</p>
    </div>

    <form action="{{ route('vendors.update', $vendor) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-building text-indigo-500"></i> Basic Information
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('name', $vendor->name) }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Legal Entity Name</label>
                                <input type="text" name="company_name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('company_name', $vendor->company_name) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Category <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="IT Services" {{ $vendor->category == 'IT Services' ? 'selected' : '' }}>IT Services</option>
                                        <option value="Logistics" {{ $vendor->category == 'Logistics' ? 'selected' : '' }}>Logistics</option>
                                        <option value="Construction" {{ $vendor->category == 'Construction' ? 'selected' : '' }}>Construction</option>
                                        <option value="Consulting" {{ $vendor->category == 'Consulting' ? 'selected' : '' }}>Consulting</option>
                                        <option value="Hardware" {{ $vendor->category == 'Hardware' ? 'selected' : '' }}>Hardware Supply</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tax ID / NPWP</label>
                                <input type="text" name="tax_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('tax_id', $vendor->tax_id) }}">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Office Address</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">{{ old('address', $vendor->address) }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Internal Notes</label>
                            <textarea name="notes" rows="2" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">{{ old('notes', $vendor->notes) }}</textarea>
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
                                <input type="email" name="email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('email', $vendor->email) }}" required>
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Official Phone</label>
                                <input type="tel" name="phone" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('phone', $vendor->phone) }}">
                            </div>
                             <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                                <input type="url" name="website" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('website', $vendor->website) }}">
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-4"></div>
                        <h4 class="text-sm font-bold text-slate-800 mb-4">Primary Contact Person</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                                <input type="text" name="contact_person" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('contact_person', $vendor->contact_person) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Job Title</label>
                                <input type="text" name="contact_position" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('contact_position', $vendor->contact_position) }}">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Direct Email</label>
                                <input type="email" name="contact_email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('contact_email', $vendor->contact_email) }}">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Direct Phone</label>
                                <input type="tel" name="contact_phone" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('contact_phone', $vendor->contact_phone) }}">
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
                            <i class="fas fa-cog text-indigo-500"></i> Settings
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor Status</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="active" {{ $vendor->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $vendor->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ $vendor->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Performance Rating</label>
                            <input type="number" name="rating" step="0.1" min="0" max="5" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('rating', $vendor->rating) }}">
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-file-upload text-indigo-500"></i> Documents
                        </h3>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-500 mb-2">Upload new documents to replace existing ones.</p>
                        <input type="file" name="documents[]" multiple class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 rounded-lg border border-slate-200 cursor-pointer">
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('vendors.show', $vendor) }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
             </div>
        </div>
    </form>
@endsection
