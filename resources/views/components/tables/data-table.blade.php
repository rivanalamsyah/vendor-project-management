@props(['headers' => [], 'rows' => [], 'actions' => false])

<div class="card overflow-hidden">
    <div class="table-container">
        <table {{ $attributes->merge(['class' => 'table']) }}>
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th class="{{ $loop->first ? 'pl-6' : '' }} {{ $loop->last && !$actions ? 'pr-6' : '' }}">
                            {{ $header }}
                        </th>
                    @endforeach
                    @if($actions)
                        <th class="text-right pr-6">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
    
    @if(isset($footer))
        <div class="bg-gray-800/50 border-t border-gray-700 p-4">
            {{ $footer }}
        </div>
    @endif
</div>
