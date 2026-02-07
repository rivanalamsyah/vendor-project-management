@props([
    'searchPlaceholder' => 'Search...',
    'filters' => [],
    'searchValue' => '',
    'filterValues' => []
])

<div class="bg-white px-4 py-3 border-b border-gray-200 sm:px-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <!-- Search -->
        <div class="flex-1 min-w-0 mb-4 sm:mb-0 sm:mr-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input
                    type="text"
                    name="search"
                    value="{{ $searchValue }}"
                    placeholder="{{ $searchPlaceholder }}"
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
            </div>
        </div>

        <!-- Filters -->
        @if(count($filters) > 0)
        <div class="flex flex-wrap gap-2">
            @foreach($filters as $filter)
            <div class="relative">
                <select
                    name="{{ $filter['name'] }}"
                    class="appearance-none bg-white border border-gray-300 rounded-md px-3 py-2 pr-8 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                >
                    <option value="">{{ $filter['label'] }}</option>
                    @foreach($filter['options'] as $value => $label)
                    <option value="{{ $value }}" {{ (isset($filterValues[$filter['name']]) && $filterValues[$filter['name']] == $value) ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            @endforeach

            <!-- Clear Filters Button -->
            <button
                type="button"
                onclick="clearFilters()"
                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
                Clear
            </button>
        </div>
        @endif
    </div>
</div>

<script>
function clearFilters() {
    // Clear search input
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.value = '';
    }

    // Clear all select filters
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
        select.selectedIndex = 0;
    });

    // Submit the form or trigger search
    const form = document.querySelector('form');
    if (form) {
        form.submit();
    }
}
</script>
