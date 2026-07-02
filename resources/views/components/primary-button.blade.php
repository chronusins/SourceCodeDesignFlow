<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-transparent transition ease-in-out duration-150']) }}
        style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 15px rgba(124,58,237,0.4);"
        onmouseover="this.style.boxShadow='0 0 25px rgba(139,92,246,0.6)'"
        onmouseout="this.style.boxShadow='0 0 15px rgba(124,58,237,0.4)'">
    {{ $slot }}
</button>
