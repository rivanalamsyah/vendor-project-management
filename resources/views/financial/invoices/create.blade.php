@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('invoices.index') }}" class="hover:text-indigo-600 transition-colors">Invoices</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Create Invoice</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Record New Invoice</h1>
        <p class="mt-1 text-slate-500">Submit a new invoice for payment processing.</p>
    </div>

    <form action="{{ route('invoices.store') }}" method="POST" enctype="multipart/form-data" x-data="invoiceForm()">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-file-invoice text-indigo-500"></i> Invoice Details
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Related Project <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="project_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Project</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Contract Reference (ID)</label>
                                <input type="number" name="contract_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Contract ID">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Invoice Title <span class="text-rose-500">*</span></label>
                                <input type="text" name="title" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g. Monthly Maintenance" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-list-ol text-indigo-500"></i> Line Items
                        </h3>
                        <button type="button" @click="addItem" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-bold hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-plus mr-1"></i> Add Line
                        </button>
                    </div>
                    <div class="p-0">
                         {{-- Hidden Inputs for Calculated Values --}}
                        <input type="hidden" name="amount" :value="subtotal">
                        <input type="hidden" name="status" value="pending">

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3">Description</th>
                                        <th class="px-6 py-3 w-24 text-center">Qty</th>
                                        <th class="px-6 py-3 w-32 text-right">Unit Price</th>
                                        <th class="px-6 py-3 w-32 text-right">Total</th>
                                        <th class="px-6 py-3 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="px-6 py-4">
                                                <input type="text" :name="'items['+index+'][desc]'" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Item Description" required>
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" x-model.number="item.qty" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" min="1">
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" x-model.number="item.price" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-right focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" min="0" step="0.01">
                                            </td>
                                            <td class="px-6 py-4 text-right font-mono font-medium text-slate-700">
                                                <span x-text="formatCurrency(item.qty * item.price, 'IDR')"></span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <button type="button" @click="removeItem(index)" class="text-slate-400 hover:text-rose-500 transition-colors">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                                <tfoot class="bg-slate-50 border-t border-slate-200">
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-slate-600">Subtotal:</td>
                                        <td class="px-6 py-4 text-right font-bold text-slate-800" x-text="formatCurrency(subtotal, 'IDR')">Rp 0</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-6 py-2 text-right font-medium text-slate-500">Tax (10%):</td>
                                        <td class="px-6 py-2 text-right font-medium text-slate-600" x-text="formatCurrency(subtotal * 0.1, 'IDR')">Rp 0</td>
                                        <td></td>
                                    </tr>
                                     <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-slate-800 text-lg">Total Payable:</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600 text-lg" x-text="formatCurrency(subtotal * 1.1, 'IDR')">Rp 0</td>
                                        <td></td>
                                    </tr>
                                tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
             <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-info-circle text-indigo-500"></i> Invoice Meta
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Invoice Number <span class="text-rose-500">*</span></label>
                            <input type="text" name="invoice_number" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="INV-2024-XXX" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Issue Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="issue_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Due Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="due_date" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Currency</label>
                            <div class="relative">
                                <select name="currency" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                    <option value="IDR" selected>IDR (Rp)</option>
                                    <option value="USD">USD ($)</option>
                                    <option value="EUR">EUR (€)</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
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
                            <p class="text-xs text-slate-500">Upload Original Invoice</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                         <i class="fas fa-save"></i> Save Invoice
                    </button>
                    <a href="{{ route('invoices.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function invoiceForm() {
        return {
            items: [
                { desc: '', qty: 1, price: 0 }
            ],
            addItem() {
                this.items.push({ desc: '', qty: 1, price: 0 });
            },
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            },
            get subtotal() {
                return this.items.reduce((sum, item) => sum + (item.qty * item.price), 0);
            },
            formatCurrency(value, currency) {
                 return new Intl.NumberFormat('id-ID', { style: 'currency', currency: currency, minimumFractionDigits: 0 }).format(value);
            }
        }
    }
</script>
@endpush
