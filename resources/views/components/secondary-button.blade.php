<button {{ $attributes->merge(['type' => 'button', 'class' => 'px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm flex items-center justify-center gap-2']) }}>
    {{ $slot }}
</button>
