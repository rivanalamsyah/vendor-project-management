<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-xl font-bold text-slate-800">Manage Invoices</h2>
        <a href="{{ route('invoices.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> New Invoice
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Invoice #</th>
                    <th class="px-6 py-4">Project & Vendor</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th class="px-6 py-4 text-center">Due Date</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $invoice)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 font-mono">{{ $invoice->invoice_number }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $invoice->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900 font-medium">{{ $invoice->project->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $invoice->vendor->name ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                             <div class="font-bold text-slate-800">${{ number_format($invoice->amount, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                             <span class="text-xs font-semibold px-2 py-1 rounded {{ $invoice->due_date && $invoice->due_date < now() && $invoice->status !== 'paid' ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-600' }}">
                                {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                             @php
                                $statusColors = [
                                    'paid' => 'emerald',
                                    'approved' => 'blue',
                                    'pending' => 'amber',
                                    'rejected' => 'rose',
                                    'overdue' => 'red',
                                ];
                                $color = $statusColors[$invoice->status] ?? 'slate';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-50 text-{{ $color }}-700 border border-{{ $color }}-100">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm transition-colors">View</a>
                            <a href="{{ route('invoices.edit', $invoice) }}" class="text-slate-500 hover:text-indigo-600 font-medium text-sm transition-colors">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-file-invoice-dollar text-4xl text-slate-200 mb-3"></i>
                                <p>No invoices found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $invoices->links() }}
    </div>
</div>
