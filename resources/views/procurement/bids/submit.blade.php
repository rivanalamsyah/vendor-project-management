@extends('layouts.app')

@section('title', 'Submit Bid')

@section('content')
     <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">
            <a href="{{ route('rfq.index') }}" class="hover:text-white">RFQs</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('rfq.show', 1) }}" class="hover:text-white">#RFQ-2024-001</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-white">Submit Proposal</span>
        </div>
        <h1 class="text-2xl font-bold text-white">Submit Bid Proposal</h1>
        <p class="text-gray-400 mt-1">For: <span class="text-white font-medium">Office Equipment Supply</span></p>
    </div>

    <form action="{{ route('bids.store') }}" method="POST" enctype="multipart/form-data" x-data="bidForm()">
        @csrf
        <input type="hidden" name="rfq_id" value="1">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="col-span-2 space-y-6">
                {{-- Pricing Table --}}
                <div class="card">
                     <div class="card-header">
                        <h3 class="card-title">Commercial Offer</h3>
                        <p class="text-xs text-gray-400 mt-1">Please enter your unit price for each requested item.</p>
                    </div>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="w-10">#</th>
                                    <th>Item</th>
                                    <th class="w-24 text-center">Qty</th>
                                    <th class="w-32">Unit Price (Rp)</th>
                                    <th class="w-32 text-right">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach([
                                    ['id' => 1, 'name' => 'Ergonomic Office Chair', 'qty' => 20],
                                    ['id' => 2, 'name' => 'Office Desk', 'qty' => 20],
                                    ['id' => 3, 'name' => 'Monitor Stand', 'qty' => 10],
                                ] as $index => $item)
                                <tr x-data="{ qty: {{ $item['qty'] }}, price: 0 }">
                                    <td class="text-gray-500">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="font-medium text-white">{{ $item['name'] }}</div>
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] }}">
                                    </td>
                                    <td class="text-center">{{ $item['qty'] }}</td>
                                    <td>
                                        <input type="number" 
                                               name="items[{{ $index }}][price]" 
                                               x-model="price" 
                                               @input="calculateTotal()"
                                               class="form-input text-sm text-right" 
                                               min="0" step="0.01" required>
                                    </td>
                                    <td class="text-right font-mono text-indigo-300" x-text="formatCurrency(qty * price)">
                                        Rp 0
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-slate-800/50">
                                <tr>
                                    <td colspan="4" class="text-right font-medium text-white py-4">Grand Total:</td>
                                    <td class="text-right font-bold text-xl text-indigo-400 py-4" x-text="grandTotalDisp">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Technical Proposal --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Technical Proposal & Documents</h3>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="form-group">
                            <label class="form-label">Cover Letter / Remarks</label>
                            <textarea name="remarks" rows="4" class="form-textarea" placeholder="Enter any additional notes, delivery timelines, or assumptions..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Attachments</label>
                            <div class="border-2 border-dashed border-gray-600 rounded-lg p-8 text-center hover:bg-white/5 transition-colors cursor-pointer relative">
                                <input type="file" name="documents[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-500 mb-2"></i>
                                <p class="text-sm text-gray-400">Drag & drop files here or click to browse</p>
                                <p class="text-xs text-gray-600 mt-1">PDF, Excel, Word (Max 10MB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="card bg-indigo-900/20 border-indigo-500/30">
                    <div class="card-body">
                        <h3 class="text-indigo-400 font-bold mb-2"><i class="fas fa-info-circle mr-2"></i>Submission Rules</h3>
                        <ul class="text-sm text-indigo-200/80 space-y-2 list-disc pl-4">
                            <li>All prices must be final and inclusive of delivery.</li>
                            <li>Bids cannot be edited after the closing date.</li>
                            <li>Technical specifications must be attached as PDF.</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Validity</h3>
                    </div>
                    <div class="card-body space-y-4">
                         <div class="form-group">
                            <label class="form-label">Delivery Time (Days)</label>
                            <input type="number" name="delivery_time" class="form-input" placeholder="e.g. 14">
                        </div>
                         <div class="form-group">
                            <label class="form-label">Quote Valid Until</label>
                            <input type="date" name="valid_until" class="form-input">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3 text-lg shadow-lg shadow-indigo-500/20">
                    Submit Final Bid
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function bidForm() {
        return {
            grandTotal: 0,
            grandTotalDisp: 'Rp 0',
            formatCurrency(value) {
                 return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(value);
            },
            calculateTotal() {
                let total = 0;
                // Note: In a real Alpine component, we'd bind to the data array. 
                // Since blade loop renders separate x-data scopes for rows, we need a global way or a parent scope.
                // For simplicity in this mock, we use DOM reading or a more complex Alpine structure.
                // A better approach for the prototype:
                
                const inputs = document.querySelectorAll('input[name^="items"][name$="[price]"]');
                inputs.forEach(input => {
                    // Extract index to find corresponding qty
                    // This is a bit hacky for a prototype but works without complex JS build steps
                    const row = input.closest('tr');
                    // Get qty from the row's alpine data if possible, or parsing DOM
                    const qtyText = row.querySelector('td:nth-child(3)').innerText;
                    const qty = parseFloat(qtyText);
                    const price = parseFloat(input.value) || 0;
                    total += qty * price;
                });
                
                this.grandTotal = total;
                this.grandTotalDisp = this.formatCurrency(total);
            }
        }
    }
</script>
@endpush
