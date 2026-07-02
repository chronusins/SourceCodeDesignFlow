<x-main-layout>
    <div class="min-h-screen flex items-center justify-center bg-yellow-50 px-4">
        <div class="text-center">
            <h1 class="text-9xl font-black text-hippie-red drop-shadow-lg">500</h1>
            <p class="text-3xl font-black uppercase tracking-widest mt-4 mb-8">Server Error</p>
            <p class="text-gray-600 font-bold mb-8">Something went wrong on our end. Please try again later.</p>
            <a href="{{ url('/') }}" class="bg-hippie-dark border-4 border-hippie-dark text-white font-black uppercase tracking-wider py-4 px-8 rounded-xl hover:bg-black transition shadow-[8px_8px_0px_0px_rgba(255,204,0,1)]">
                Return Home
            </a>
        </div>
    </div>
</x-main-layout>
