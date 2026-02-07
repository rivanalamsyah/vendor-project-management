@props(['name', 'label', 'checked' => false, 'type' => 'checkbox', 'value' => '1'])

<div class="form-group">
    @if($type === 'toggle')
        <label class="flex items-center cursor-pointer">
            <div class="relative inline-block w-10 h-5 align-middle select-none transition duration-200 ease-in">
                <input type="checkbox" 
                       name="{{ $name }}" 
                       id="{{ $name }}" 
                       value="{{ $value }}"
                       {{ $checked ? 'checked' : '' }}
                       {{ $attributes->merge(['class' => 'toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-700 bg-gray-700']) }}/>
                <label for="{{ $name }}" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer border border-gray-600"></label>
            </div>
            @if($label)
                <span class="ml-3 text-sm text-gray-300 font-medium">{{ $label }}</span>
            @endif
        </label>
    @else
        <div class="flex items-start">
            <input 
                type="checkbox" 
                name="{{ $name }}" 
                id="{{ $name }}" 
                value="{{ $value }}"
                {{ $checked ? 'checked' : '' }}
                {{ $attributes->merge(['class' => 'mt-1 h-4 w-4 rounded border-gray-600 bg-gray-700 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-gray-800']) }}
            >
            @if($label)
                <label for="{{ $name }}" class="ml-2 block text-sm text-gray-300">
                    {{ $label }}
                </label>
            @endif
        </div>
    @endif
    
    @error($name)
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

@once
    @push('styles')
    <style>
        .toggle-checkbox:checked { right: 0; border-color: #10b981; }
        .toggle-checkbox:checked + .toggle-label { background-color: #10b981; }
        .toggle-checkbox { right: 50%; transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1); }
    </style>
    @endpush
@endonce
