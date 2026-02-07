<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-xl font-bold text-slate-800">Manage Contracts</h2>
        <a href="{{ route('contracts.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> New Contract
        </a>
    </div>

    <!-- Filters -->
    <div class="p-4 bg-white border-b border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search contracts..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
            </div>
        </div>
        <div>
            <div class="relative">
                 <select wire:model.live="status" class="w-full pl-4 pr-10 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                    <option value="">All Statuses</option>
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="terminated">Terminated</option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
            </div>
        </div>
        <div>
            <div class="relative">
                <select wire:model.live="project_id" class="w-full pl-4 pr-10 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Contract Info</th>
                    <th class="px-6 py-4">Project & Vendor</th>
                    <th class="px-6 py-4">Value</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($contracts as $contract)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 font-mono text-xs mb-1">{{ $contract->contract_number }}</div>
                            <div class="text-sm text-slate-600 font-medium truncate max-w-xs">{{ $contract->title }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900 font-medium">{{ $contract->project->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $contract->vendor->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono font-medium text-slate-700">${{ number_format($contract->value, 2) }}</span>
                        </td>
                         <td class="px-6 py-4">
                             @php
                                $statusColors = [
                                    'active' => 'emerald',
                                    'completed' => 'blue',
                                    'draft' => 'slate',
                                    'terminated' => 'rose',
                                    'expired' => 'amber',
                                ];
                                $color = $statusColors[$contract->status] ?? 'slate';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-50 text-{{ $color }}-700 border border-{{ $color }}-100">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('contracts.show', $contract) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm transition-colors">View</a>
                            <a href="{{ route('contracts.edit', $contract) }}" class="text-slate-500 hover:text-indigo-600 font-medium text-sm transition-colors">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-file-contract text-4xl text-slate-200 mb-3"></i>
                                <p>No contracts found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $contracts->links() }}
    </div>
</div>
