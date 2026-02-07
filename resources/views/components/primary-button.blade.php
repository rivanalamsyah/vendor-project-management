<button {{ $attributes->merge(['type' => 'submit', 'class' => 'px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center justify-center gap-2']) }}>
    {{ $slot }}
</button>
