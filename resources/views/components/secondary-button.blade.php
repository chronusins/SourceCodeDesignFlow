<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 rounded-lg font-semibold text-xs text-purple-200 uppercase tracking-widest shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-transparent disabled:opacity-25 transition ease-in-out duration-150']) }}
        style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);">
    {{ $slot }}
</button>
