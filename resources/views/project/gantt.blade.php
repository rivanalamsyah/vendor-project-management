<div class="card overflow-hidden">
    <div class="card-header flex justify-between items-center bg-slate-800">
        <h3 class="card-title">Gantt Chart Timeline</h3>
        <div class="flex gap-2">
            <button class="btn btn-xs btn-secondary">Day</button>
            <button class="btn btn-xs btn-primary">Week</button>
            <button class="btn btn-xs btn-secondary">Month</button>
        </div>
    </div>
    <div class="card-body p-0 overflow-x-auto">
        <div class="min-w-[800px] relative">
            {{-- Header/Calendar Row --}}
            <div class="flex border-b border-gray-700 bg-slate-800/50">
                <div class="w-64 p-3 border-r border-gray-700 text-xs font-semibold uppercase text-gray-400">Task Name</div>
                @foreach(['Jan W1', 'Jan W2', 'Jan W3', 'Jan W4', 'Feb W1', 'Feb W2'] as $week)
                    <div class="flex-1 p-3 text-center border-r border-gray-700/50 text-xs text-gray-400">{{ $week }}</div>
                @endforeach
            </div>

            {{-- Task Rows --}}
            @php
                $tasks = [
                    ['name' => 'Project Kickoff', 'start' => 0, 'dur' => 1, 'color' => 'bg-emerald-500'],
                    ['name' => 'Requirements Gathering', 'start' => 1, 'dur' => 2, 'color' => 'bg-indigo-500'],
                    ['name' => 'Vendor Selection', 'start' => 2, 'dur' => 3, 'color' => 'bg-amber-500'],
                    ['name' => 'Site Survey', 'start' => 3, 'dur' => 1, 'color' => 'bg-blue-500'],
                    ['name' => 'Contract Signing', 'start' => 5, 'dur' => 1, 'color' => 'bg-purple-500'],
                ];
            @endphp

            @foreach($tasks as $task)
            <div class="flex border-b border-gray-700/30 hover:bg-white/5 transition-colors relative group">
                <div class="w-64 p-3 border-r border-gray-700 text-sm font-medium text-white truncate pl-6 relative">
                    {{ $task['name'] }}
                </div>
                {{-- Calendar Grid Cells --}}
                @for($i=0; $i<6; $i++)
                    <div class="flex-1 border-r border-gray-700/20"></div>
                @endfor

                {{-- Task Bar Overlay --}}
                <div class="absolute top-2 bottom-2 rounded-md shadow-lg {{ $task['color'] }} group-hover:brightness-110 cursor-pointer flex items-center justify-center text-[10px] text-white font-bold tracking-wider"
                     style="left: calc(16rem + {{ $task['start'] * 16.66 }}%); width: calc({{ $task['dur'] * 16.66 }}%); transition: all 0.3s;">
                    <!-- Tooltip could go here -->
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="card-footer text-xs text-gray-500 flex gap-4">
        <div class="flex items-center gap-1"><span class="w-2 h-2 rounded bg-emerald-500"></span> Completed</div>
        <div class="flex items-center gap-1"><span class="w-2 h-2 rounded bg-indigo-500"></span> In Progress</div>
        <div class="flex items-center gap-1"><span class="w-2 h-2 rounded bg-amber-500"></span> Pending</div>
    </div>
</div>
