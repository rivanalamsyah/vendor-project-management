@props([
    'title',
    'value',
    'icon' => null,
    'color' => 'indigo', // Default changed to indigo to match theme
    'trend' => null,
    'trendUp' => true
])

@php
    $colors = [
        'indigo' => 'text-indigo-600 bg-indigo-50',
        'blue' => 'text-blue-600 bg-blue-50',
        'green' => 'text-emerald-600 bg-emerald-50',
        'emerald' => 'text-emerald-600 bg-emerald-50',
        'orange' => 'text-amber-600 bg-amber-50',
        'amber' => 'text-amber-600 bg-amber-50',
        'red' => 'text-rose-600 bg-rose-50',
        'rose' => 'text-rose-600 bg-rose-50',
        'purple' => 'text-purple-600 bg-purple-50',
        'teal' => 'text-teal-600 bg-teal-50',
    ];
    $iconClass = $colors[$color] ?? $colors['indigo'];
@endphp

<div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
    <div class="flex items-center justify-between mb-4">
        <div>
             <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">
                {{ $title }}
            </p>
             <h3 class="text-2xl font-bold text-slate-900 mt-1">
                {{ $value }}
            </h3>
        </div>
        @if($icon)
        <div class="p-3 rounded-xl {{ $iconClass }} flex items-center justify-center">
            {!! $icon !!}
        </div>
        @endif
    </div>
   
    @if($trend)
    <div class="flex items-center text-xs">
        <span class="font-bold {{ $trendUp ? 'text-emerald-600' : 'text-rose-600' }} flex items-center gap-1">
            <i class="fas fa-{{ $trendUp ? 'arrow-up' : 'arrow-down' }}"></i> {{ $trend }}
        </span>
        <span class="text-slate-400 ml-2">vs last month</span>
    </div>
    @endif
</div>
