<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            {{ __('Create Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-8 p-4 rounded-xl font-bold"
                     style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl p-8 shadow-2xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <!-- Service info -->
                <div class="mb-8 pb-8" style="border-bottom: 1px solid rgba(139,92,246,0.3);">
                    <h3 class="text-3xl font-black uppercase mb-2 text-white">{{ $service->name }}</h3>
                    <p class="text-purple-300 font-semibold">{{ $service->description }}</p>
                    <p class="text-2xl font-black mt-4" style="color: #c084fc;">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                </div>

                <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <div class="mb-8">
                        <label class="block font-black uppercase tracking-wider text-purple-200 mb-4 text-lg">Upload Brief (PDF/JPG/PNG)</label>
                        <div class="rounded-2xl p-8 text-center cursor-pointer transition"
                             style="border: 2px dashed rgba(139,92,246,0.5); background: rgba(124,58,237,0.1);"
                             onmouseover="this.style.background='rgba(124,58,237,0.2)'"
                             onmouseout="this.style.background='rgba(124,58,237,0.1)'"
                             onclick="document.getElementById('brief_file').click()">
                            <div style="color: #8b5cf6; font-size: 2rem; margin-bottom: 8px;">📁</div>
                            <p class="font-bold text-purple-300 uppercase tracking-widest text-sm">Click to select file</p>
                            <input type="file" name="brief_file" id="brief_file" class="hidden"
                                   accept=".pdf,.jpg,.jpeg,.png" required
                                   onchange="document.getElementById('file-name').innerText = this.files[0].name">
                            <p id="file-name" class="mt-4 font-black text-white"></p>
                        </div>
                        <p class="text-sm font-semibold text-purple-400 mt-2">Max file size: 5MB</p>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('services.index') }}"
                           class="font-black uppercase tracking-wider py-4 px-8 rounded-xl transition text-purple-200"
                           style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);">
                            Cancel
                        </a>
                        <button type="submit"
                                class="font-black uppercase tracking-wider py-4 px-8 rounded-xl text-white transition"
                                style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 25px rgba(124,58,237,0.5);">
                            Confirm Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
