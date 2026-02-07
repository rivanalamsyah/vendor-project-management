@props(['name', 'label' => null, 'multiple' => false, 'accept' => '*/*', 'required' => false])

<div class="form-group">
    @if($label)
        <label class="form-label">
            {{ $label }}
            @if($required) <span class="text-red-400">*</span> @endif
        </label>
    @endif

    <div class="relative group">
        <div class="border-2 border-dashed border-gray-600 rounded-lg p-6 text-center hover:bg-white/5 hover:border-indigo-500 transition-all cursor-pointer relative bg-gray-800/50">
            <input 
                type="file" 
                name="{{ $name . ($multiple ? '[]' : '') }}" 
                id="{{ $name }}" 
                {{ $multiple ? 'multiple' : '' }}
                accept="{{ $accept }}"
                {{ $required ? 'required' : '' }}
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                @change="fileChosen"
            >
            
            <div class="space-y-2 pointer-events-none" x-data="{ files: [] }" @change.window="if ($event.target.name === '{{ $name }}' || $event.target.name === '{{ $name }}[]') files = Array.from($event.target.files)">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 group-hover:text-indigo-400 transition-colors"></i>
                
                <template x-if="files.length === 0">
                    <div>
                        <p class="text-sm text-gray-300 font-medium">Click to upload or drag and drop</p>
                        <p class="text-xs text-gray-500 mt-1">SVG, PNG, JPG or PDF (max. 10MB)</p>
                    </div>
                </template>

                <template x-if="files.length > 0">
                    <div class="text-left bg-gray-700/50 p-2 rounded">
                        <p class="text-xs text-indigo-300 font-bold mb-1">Selected Files:</p>
                        <template x-for="file in files">
                            <div class="flex items-center gap-2 text-xs text-gray-300">
                                <i class="fas fa-file"></i>
                                <span x-text="file.name"></span>
                                <span class="text-gray-500" x-text="'(' + (file.size/1024).toFixed(1) + 'KB)'"></span>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @error($name)
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
