@props([
    'headers' => [],
    'items' => [],
    'hasActions' => false,
    'title' => null,
])

<div class="w-full overflow-hidden bg-white rounded-2xl border border-slate-200 shadow-sm">
    @if($title)
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800">{{ $title }}</h3>
    </div>
    @endif
    
    <div class="w-full overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    @foreach($headers as $header)
                    <th class="px-6 py-4">{{ $header }}</th>
                    @endforeach
                    @if($hasActions)
                    <th class="px-6 py-4 text-right">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>
    
    @if(isset($pagination))
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $pagination }}
    </div>
    @endif
</div>
