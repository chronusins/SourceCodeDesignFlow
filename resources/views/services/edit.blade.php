<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            {{ __('Edit Service') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl p-8 shadow-2xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Service Name</label>
                        <input type="text" name="name"
                               class="w-full rounded-xl p-3 font-bold text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                               style="background: rgba(13,0,25,0.65); border: 1.5px solid rgba(139,92,246,0.5);"
                               value="{{ old('name', $service->name) }}" required>
                        @error('name') <span class="text-red-400 font-bold text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full rounded-xl p-3 font-bold text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                                  style="background: rgba(13,0,25,0.65); border: 1.5px solid rgba(139,92,246,0.5);"
                                  required>{{ old('description', $service->description) }}</textarea>
                        @error('description') <span class="text-red-400 font-bold text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Price (Rp)</label>
                        <input type="number" name="price"
                               class="w-full rounded-xl p-3 font-bold text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                               style="background: rgba(13,0,25,0.65); border: 1.5px solid rgba(139,92,246,0.5);"
                               value="{{ old('price', $service->price) }}" required min="0">
                        @error('price') <span class="text-red-400 font-bold text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-8">
                        <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Image Thumbnail (JPG/PNG)</label>
                        @if($service->image)
                            <div class="mb-4">
                                <img src="{{ Storage::url($service->image) }}"
                                     class="h-32 object-cover rounded-xl"
                                     style="border: 2px solid rgba(139,92,246,0.5);">
                            </div>
                        @endif
                        <input type="file" name="image"
                               class="w-full rounded-xl p-2 font-bold text-purple-200"
                               style="background: rgba(13,0,25,0.5); border: 1.5px solid rgba(139,92,246,0.4);"
                               accept="image/jpeg, image/png, image/jpg">
                        <p class="text-xs font-semibold text-purple-400 mt-1">Leave blank if you don't want to change the image.</p>
                        @error('image') <span class="text-red-400 font-bold text-sm">{{ $message }}</span> @enderror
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
                            Update Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
