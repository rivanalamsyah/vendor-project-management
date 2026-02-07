<button {{ $attributes->merge(['type' => 'button', 'class' => 'px-4 py-2 bg-rose-600 text-white rounded-xl hover:bg-rose-700 hover:shadow-lg hover:shadow-rose-500/30 transition-all font-bold text-sm flex items-center justify-center gap-2']) }}>
    {{ $slot }}
</button>
