@props(['error' => null])

@if($error)
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ $error }}</span>
        <button type="button" class="float-right" onclick="this.parentElement.style.display='none'">
            <span class="text-red-700">&times;</span>
        </button>
    </div>
@endif
