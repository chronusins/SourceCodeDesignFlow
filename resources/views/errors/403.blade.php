<x-main-layout>
    <div class="min-h-screen flex items-center justify-center bg-yellow-50 px-4">
        <div class="text-center">
            <h1 class="text-9xl font-black text-hippie-dark drop-shadow-lg">403</h1>
            <p class="text-3xl font-black uppercase tracking-widest mt-4 mb-8">Forbidden Access</p>
            <p class="text-gray-600 font-bold mb-8">You don't have permission to view this page. This action is logged.</p>
            <a href="{{ url('/') }}" class="bg-hippie-yellow border-4 border-hippie-dark text-hippie-dark font-black uppercase tracking-wider py-4 px-8 rounded-xl hover:bg-yellow-400 transition shadow-[8px_8px_0px_0px_rgba(51,51,51,1)]">
                Return Home
            </a>
        </div>
    </div>
</x-main-layout>
