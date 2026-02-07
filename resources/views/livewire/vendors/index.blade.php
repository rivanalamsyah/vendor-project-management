<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-xl font-bold text-slate-800">Manage Vendors</h2>
        <a href="{{ route('vendors.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> New Vendor
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Company Name</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Rating</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($vendors as $vendor)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $vendor->company_name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5 font-mono">{{ $vendor->registration_number }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900 font-medium">{{ $vendor->contact_person }}</div>
                            <div class="text-xs text-indigo-500 hover:text-indigo-700 hover:underline">
                                <a href="mailto:{{ $vendor->email }}">{{ $vendor->email }}</a>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                             @php
                                $statusColors = [
                                    'active' => 'emerald',
                                    'inactive' => 'slate',
                                    'suspended' => 'rose',
                                    'pending' => 'amber',
                                ];
                                $color = $statusColors[$vendor->status] ?? 'slate';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-50 text-{{ $color }}-700 border border-{{ $color }}-100">
                                {{ ucfirst($vendor->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-star text-amber-400 text-xs"></i>
                                <span class="font-bold text-slate-700">{{ number_format($vendor->rating, 1) }}</span>
                                <span class="text-xs text-slate-400">/ 5.0</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('vendors.show', $vendor) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm transition-colors">View</a>
                            <a href="{{ route('vendors.edit', $vendor) }}" class="text-slate-500 hover:text-indigo-600 font-medium text-sm transition-colors">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-store-slash text-4xl text-slate-200 mb-3"></i>
                                <p>No vendors found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $vendors->links() }}
    </div>
</div>
