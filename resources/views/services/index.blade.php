<x-main-layout>
    <!-- Services Section -->
    <div id="services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-16 relative">
            <div class="inline-block mb-3 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest"
                 style="background: rgba(124,58,237,0.2); border: 1px solid rgba(139,92,246,0.3); color: #c4b5fd;">
                What We Offer
            </div>
            <h2 class="text-4xl font-black uppercase tracking-tight text-white">Our Services</h2>
            <div class="h-1 w-24 mx-auto mt-4 rounded-full" style="background: linear-gradient(90deg, #7c3aed, #8b5cf6);"></div>

            @auth
                @if(Auth::user()->hasRole('Admin'))
                    <div class="absolute right-0 top-0">
                        <a href="{{ route('services.create') }}"
                           class="inline-flex items-center gap-2 font-bold uppercase py-3 px-6 rounded-xl text-white transition"
                           style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Service
                        </a>
                    </div>
                @endif
            @endauth
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-xl text-center max-w-2xl mx-auto font-bold uppercase tracking-wider"
                 style="background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac;" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                @php $isCustom = str_contains(strtolower($service->name), 'more') || str_contains(strtolower($service->name), 'custom'); @endphp
                <div class="service-card rounded-3xl overflow-hidden flex flex-col group">
                    <!-- Image area -->
                    <div class="h-48 relative shrink-0 overflow-hidden" style="background: rgba(30,0,64,0.6);">
                        @if($service->image)
                            <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}"
                                 class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-5xl mb-2">🎨</div>
                                    <span class="text-purple-400 opacity-60 font-bold text-xs uppercase tracking-widest">No Preview</span>
                                </div>
                            </div>
                        @endif
                        <!-- Price badge -->
                        @if($isCustom)
                            <div class="absolute top-4 right-4 font-black px-4 py-1.5 rounded-full text-sm shadow-lg"
                                 style="background: linear-gradient(135deg,#059669,#047857); color:#d1fae5;">
                                Harga Kustom
                            </div>
                        @else
                            <div class="absolute top-4 right-4 price-badge font-black px-4 py-1.5 rounded-full text-sm shadow-lg">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-7 flex-1 flex flex-col">
                        <h3 class="text-xl font-black uppercase tracking-tight mb-2 text-white">{{ $service->name }}</h3>
                        <p class="text-purple-300 text-sm font-medium mb-6 flex-1 leading-relaxed">{{ $service->description }}</p>

                        <div class="mt-auto space-y-3">
                            @auth
                                @if($isCustom)
                                    <a href="{{ route('custom-design.form') }}"
                                       class="flex items-center justify-center gap-2 w-full text-center font-black uppercase tracking-wider py-3 rounded-xl text-white transition group/btn"
                                       style="background: linear-gradient(135deg, #059669, #047857); box-shadow: 0 0 15px rgba(5,150,105,0.4);"
                                       onmouseover="this.style.boxShadow='0 0 30px rgba(5,150,105,0.6)'"
                                       onmouseout="this.style.boxShadow='0 0 15px rgba(5,150,105,0.4)'">
                                        💬 Contact Designer
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </a>
                                @else
                                <a href="{{ route('orders.create', ['service_id' => $service->id]) }}"
                                   class="flex items-center justify-center gap-2 w-full text-center font-black uppercase tracking-wider py-3 rounded-xl text-white transition group/btn"
                                   style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 15px rgba(124,58,237,0.3);"
                                   onmouseover="this.style.boxShadow='0 0 30px rgba(139,92,246,0.6)'"
                                   onmouseout="this.style.boxShadow='0 0 15px rgba(124,58,237,0.3)'">
                                    Order Now
                                    <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>
                                @endif
                            @else
                                @if($isCustom)
                                    <a href="{{ route('custom-design.form') }}"
                                       class="flex items-center justify-center gap-2 w-full text-center font-black uppercase tracking-wider py-3 rounded-xl text-white transition"
                                       style="background: linear-gradient(135deg, #059669, #047857); box-shadow: 0 0 15px rgba(5,150,105,0.4);">
                                        💬 Fill Brief & Contact
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="flex items-center justify-center gap-2 w-full text-center font-black uppercase tracking-wider py-3 rounded-xl text-white transition"
                                       style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 15px rgba(124,58,237,0.3);">
                                        Login to Order
                                    </a>
                                @endif
                            @endauth

                            @auth
                                @if(Auth::user()->hasRole('Admin'))
                                    <div class="flex space-x-2 pt-4 mt-2" style="border-top: 1px solid rgba(139,92,246,0.2);">
                                        <a href="{{ route('services.edit', $service) }}"
                                           class="flex-1 text-center font-bold uppercase py-2 rounded-lg transition text-purple-200 text-sm"
                                           style="background: rgba(139,92,246,0.2); border: 1px solid rgba(139,92,246,0.3);">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('services.destroy', $service) }}" method="POST" class="flex-1"
                                              onsubmit="return confirm('Delete this service?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full text-center font-bold uppercase py-2 rounded-lg transition text-sm"
                                                    style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5;">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-main-layout>
