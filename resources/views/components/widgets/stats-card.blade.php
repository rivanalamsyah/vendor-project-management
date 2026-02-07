@props(['title', 'value', 'icon' => 'chart-bar', 'color' => 'indigo', 'subtext' => null, 'trend' => null])

@php
    $colorClass = match($color) {
        'emerald', 'green' => 'text-emerald-400 bg-emerald-500/10 border-l-4 border-emerald-500',
        'amber', 'yellow' => 'text-amber-400 bg-amber-500/10 border-l-4 border-amber-500',
        'red', 'rose' => 'text-red-400 bg-red-500/10 border-l-4 border-red-500',
        'purple' => 'text-purple-400 bg-purple-500/10 border-l-4 border-purple-500',
        default => 'text-indigo-400 bg-indigo-500/10 border-l-4 border-indigo-500',
    };
    
    $bgClass = 'bg-slate-800'; // Base card bg
@endphp

<div {{ $attributes->merge(['class' => "card p-4 $bgClass $colorClass"]) }}>
    <div class="flex justify-between items-start">
        <div>
            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">{{ $title }}</p>
            <h3 class="text-2xl font-bold text-white mt-1">{{ $value }}</h3>
            
            @if($subtext)
                <p class="text-xs text-gray-500 mt-1">{{ $subtext }}</p>
            @endif
        </div>
        
        <div class="p-2 rounded-lg bg-white/5">
            <i class="fas fa-{{ $icon }} text-xl opacity-80"></i>
        </div>
    </div>
    
    @if($trend)
        <div class="mt-3 flex items-center text-xs">
            <span class="{{ $trend > 0 ? 'text-emerald-400' : 'text-red-400' }} font-bold">
                <i class="fas fa-arrow-{{ $trend > 0 ? 'up' : 'down' }} mr-1"></i>
                {{ abs($trend) }}%
            </span>
            <span class="text-gray-500 ml-2">vs last month</span>
        </div>
    @endif
</div>
