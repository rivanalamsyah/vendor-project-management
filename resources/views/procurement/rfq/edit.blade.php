@extends('layouts.app')

@section('title', 'Edit RFQ')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('procurement.rfq.index') }}" class="hover:text-indigo-600 transition-colors">RFQs</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit RFQ</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit: {{ $rfq->title }}</h1>
        <p class="mt-1 text-slate-500">Modify your request details or timeline.</p>
    </div>

    <form action="{{ route('procurement.rfq.update', $rfq->id) }}" method="POST" x-data="rfqForm({{ $rfq->items ?? '[]' }})">
        @csrf
        @method('PUT')
        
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
                            <input type="text" name="title" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $rfq->title }}" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Project Association <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="project_id" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                                        <option value="">Select Project</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" {{ $rfq->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Procurement Type</label>
                                <div class="relative">
                                    <select name="category" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="goods" {{ $rfq->category == 'goods' ? 'selected' : '' }}>Goods</option>
                                        <option value="services" {{ $rfq->category == 'services' ? 'selected' : '' }}>Services</option>
                                        <option value="works" {{ $rfq->category == 'works' ? 'selected' : '' }}>Works</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Description / Scope of Work</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">{{ $rfq->description }}</textarea>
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
                                                <input type="text" :name="'items['+index+'][name]'" x-model="item.name" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors mb-2" required>
                                                {{-- Optional description input could be added here similar to create --}}
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" :name="'items['+index+'][quantity]'" x-model="item.quantity" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" min="1">
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="relative">
                                                     <select :name="'items['+index+'][unit]'" x-model="item.unit" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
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
                             <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                        <option value="draft" {{ $rfq->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="open" {{ $rfq->status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="closed" {{ $rfq->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        <option value="awarded" {{ $rfq->status == 'awarded' ? 'selected' : '' }}>Awarded</option>
                                        <option value="cancelled" {{ $rfq->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                        </div>

                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Submission Deadline</label>
                            <input type="date" name="deadline" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $rfq->deadline ? \Carbon\Carbon::parse($rfq->deadline)->format('Y-m-d') : '' }}">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold flex items-center justify-center gap-2">
                         <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('procurement.rfq.show', $rfq->id) }}" class="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-center">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function rfqForm(existingItems) {
        return {
            items: existingItems.length ? existingItems : [
                { name: '', quantity: 1, unit: 'pcs' }
            ],
            addItem() {
                this.items.push({ name: '', quantity: 1, unit: 'pcs' });
            },
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            }
        }
    }
</script>
@endpush
