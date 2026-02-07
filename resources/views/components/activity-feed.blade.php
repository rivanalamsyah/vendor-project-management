@props([
    'activities' => []
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800 flex items-center gap-2">
            <i class="fas fa-history text-indigo-500"></i> Recent Activity
        </h3>
    </div>
    <div class="p-6">
        <ul class="relative border-l border-slate-200 ml-3 space-y-6">
            @forelse($activities as $activity)
            <li class="ml-6 relative">
                 <span class="absolute flex items-center justify-center w-6 h-6 bg-white rounded-full -left-9 ring-4 ring-slate-50 border border-slate-200">
                    @if(($activity->action ?? '') === 'create')
                        <i class="fas fa-plus text-[10px] text-emerald-500"></i>
                    @elseif(($activity->action ?? '') === 'update')
                        <i class="fas fa-pencil-alt text-[10px] text-amber-500"></i>
                    @elseif(($activity->action ?? '') === 'delete')
                         <i class="fas fa-trash text-[10px] text-rose-500"></i>
                    @else
                        <i class="fas fa-circle text-[8px] text-indigo-500"></i>
                    @endif
                </span>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                     <div>
                        <p class="text-sm font-semibold text-slate-800">
                             {{ $activity->user->name ?? 'System' }} 
                             <span class="font-normal text-slate-500">{{ $activity->description }}</span>
                        </p>
                         @if(isset($activity->module))
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600 mt-1 uppercase tracking-wide">
                            {{ $activity->module }}
                        </span>
                        @endif
                    </div>
                    <time class="text-xs text-slate-400 whitespace-nowrap">{{ $activity->created_at->diffForHumans() }}</time>
                </div>
            </li>
            @empty
            <li class="ml-6 text-sm text-slate-500 italic text-center py-4">No recent activity detected.</li>
            @endforelse
        </ul>
    </div>
</div>
