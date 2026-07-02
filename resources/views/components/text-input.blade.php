@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg shadow-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-transparent transition ease-in-out duration-150']) }}
       style="background: rgba(13,0,25,0.65); border: 1.5px solid rgba(139,92,246,0.5); color: white;"
       onfocus="this.style.borderColor='rgba(139,92,246,0.9)'"
       onblur="this.style.borderColor='rgba(139,92,246,0.5)'">
