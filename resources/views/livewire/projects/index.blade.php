<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-xl font-bold text-slate-800">Manage Projects</h2>
        <a href="{{ route('projects.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> New Project
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Project Name</th>
                    <th class="px-6 py-4">Manager</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Dates</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($projects as $project)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $project->name }}</div>
                            <div class="text-xs text-slate-500 truncate max-w-xs mt-0.5">{{ Str::limit($project->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900 font-medium">{{ $project->projectManager->name ?? 'Unassigned' }}</div>
                        </td>
                        <td class="px-6 py-4">
                             @php
                                $statusColors = [
                                    'completed' => 'emerald',
                                    'in_progress' => 'blue',
                                    'planned' => 'slate',
                                    'on_hold' => 'amber',
                                    'cancelled' => 'rose',
                                ];
                                $color = $statusColors[$project->status] ?? 'slate';
                            @endphp
                             <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-50 text-{{ $color }}-700 border border-{{ $color }}-100">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <div class="text-slate-500"><span class="font-medium text-slate-700">Start:</span> {{ $project->start_date ? $project->start_date->format('M d, Y') : '-' }}</div>
                            <div class="text-slate-500 mt-0.5"><span class="font-medium text-slate-700">End:</span> {{ $project->end_date ? $project->end_date->format('M d, Y') : '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm transition-colors">View</a>
                            <a href="{{ route('projects.edit', $project) }}" class="text-slate-500 hover:text-indigo-600 font-medium text-sm transition-colors">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-folder-open text-4xl text-slate-200 mb-3"></i>
                                <p>No projects found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $projects->links() }}
    </div>
</div>
