@extends('layouts.app')

@section('title', 'Create New RFQ')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('procurement.rfq.index') }}" class="hover:text-indigo-600 transition-colors">RFQs</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Create Request</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create Request for Quotation</h1>
        <p class="mt-1 text-slate-500">Initiate a new procurement process.</p>
    </div>

    <form action="{{ route('procurement.rfq.store') }}" method="POST" x-data="rfqForm()">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Form --}}
            <div class="col-span-2 space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-info-circle text-indigo-500"></i> General Information
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">RFQ Title <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="e.g., Q1 Office Supplies Restock" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Project Association <span class="text-rose-500">*</span></label>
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
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Procurement Type</label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="goods">Goods</option>
                                        <option value="services">Services</option>
                                        <option value="works">Works</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Description / Scope of Work</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Describe the requirements in detail..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                     <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-list text-indigo-500"></i> Items Requested
                        </h3>
                        <button type="button" @click="addItem" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-bold hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-plus mr-1"></i> Add Item
                        </button>
                    </div>
                    <div class="p-0">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3 w-16 text-center">#</th>
                                        <th class="px-6 py-3">Item Name / Description</th>
                                        <th class="px-6 py-3 w-32 text-center">Qty</th>
                                        <th class="px-6 py-3 w-32">Unit</th>
                                        <th class="px-6 py-3 w-16"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="hover:bg-slate-50/50">
                                            <td x-text="index + 1" class="px-6 py-4 text-center text-slate-400 font-mono text-xs"></td>
                                            <td class="px-6 py-4">
                                                <input type="text" :name="'items['+index+'][name]'" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors mb-2" placeholder="Item Name" required>
                                                <input type="text" :name="'items['+index+'][description]'" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Description (optional)">
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" :name="'items['+index+'][quantity]'" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" min="1" value="1">
                                            </td>
                                            <td class="px-6 py-4">
                                                 <div class="relative">
                                                    <select :name="'items['+index+'][unit]'" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                                        <option value="pcs">Pcs</option>
                                                        <option value="box">Box</option>
                                                        <option value="kg">Kg</option>
                                                        <option value="hr">Hr</option>
                                                        <option value="set">Set</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <button type="button" @click="removeItem(index)" class="text-slate-400 hover:text-rose-500 transition-colors p-2 rounded-full hover:bg-rose-50">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                         <div class="p-4 bg-slate-50 border-t border-slate-100 text-center" x-show="items.length === 0">
                            <span class="text-slate-500 text-sm">No items added. Click "Add Item" to start.</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
             <div class="space-y-6 animate-fade-in-up delay-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-clock text-indigo-500"></i> Timeline
                        </h3>
                    </div>
                    <div class="p-6">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Submission Deadline <span class="text-rose-500">*</span></label>
                        <input type="date" name="deadline" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                        <input type="hidden" name="status" value="open">
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                             <i class="fas fa-users-cog text-indigo-500"></i> Vendor Invitation
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Visibility</label>
                            <div class="flex flex-col gap-2">
                                <label class="flex items-center gap-3 cursor-pointer group p-2 rounded-lg hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                                    <input type="radio" name="visibility" value="public" class="text-indigo-600 focus:ring-indigo-500 h-4 w-4 border-slate-300" checked>
                                    <div>
                                        <span class="block text-sm font-medium text-slate-900">Public Tender</span>
                                        <span class="block text-xs text-slate-500">Visible to all registered vendors</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group p-2 rounded-lg hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                                    <input type="radio" name="visibility" value="invite_only" class="text-indigo-600 focus:ring-indigo-500 h-4 w-4 border-slate-300">
                                     <div>
                                        <span class="block text-sm font-medium text-slate-900">Invite Only</span>
                                        <span class="block text-xs text-slate-500">Only selected vendors can bid</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Select Vendors (Optional)</label>
                            <select multiple name="vendors[]" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors h-32">
                                <option value="1">Acme Corp</option>
                                <option value="2">Global Tech Solutions</option>
                                <option value="3">Office Mart Inc</option>
                            </select>
                            <p class="text-xs text-slate-500 mt-1">Hold Ctrl (Cmd) to select multiple</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Publish RFQ
                    </button>
                    <a href="{{ route('procurement.rfq.index') }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function rfqForm() {
        return {
            items: [
                { name: '', description: '', quantity: 1, unit: 'pcs' }
            ],
            addItem() {
                this.items.push({ name: '', description: '', quantity: 1, unit: 'pcs' });
            },
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                } else if (this.items.length === 1) {
                     // Optionally clear the last item instead of removing
                     this.items[0] = { name: '', description: '', quantity: 1, unit: 'pcs' };
                }
            }
        }
    }
</script>
@endpush
