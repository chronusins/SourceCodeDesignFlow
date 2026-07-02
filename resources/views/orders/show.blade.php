<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            {{ __('Order Details #') }}{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if($errors->any())
                <div class="p-4 rounded-xl font-bold"
                     style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;" role="alert">
                    <ul class="font-bold list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="p-4 rounded-xl font-bold uppercase tracking-wider"
                     style="background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac;" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Order Info Card -->
            <div class="overflow-hidden rounded-3xl p-8 shadow-2xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-2xl font-black uppercase mb-4 text-white">Service Information</h3>
                        <p class="text-lg font-bold text-white">{{ $order->service->name }}</p>
                        <p class="text-purple-300 font-semibold mt-2">{{ $order->service->description }}</p>
                        <p class="text-xl font-black mt-4" style="color: #c084fc;">Rp {{ number_format($order->service->price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black uppercase mb-4 text-white">Order Status</h3>
                        <span class="px-4 py-2 rounded-full text-lg font-black uppercase
                            {{ $order->status === 'Completed'
                                ? 'bg-green-900/40 text-green-300 border border-green-700/50'
                                : ($order->status === 'Pending'
                                    ? 'bg-gray-800/60 text-gray-300 border border-gray-600/50'
                                    : 'bg-purple-900/50 text-purple-200 border border-purple-600/50') }}">
                            {{ $order->status }}
                        </span>

                        <div class="mt-8 space-y-3">
                            @if($order->brief_file)
                                <a href="{{ route('orders.download-brief', $order) }}"
                                   class="inline-block font-bold uppercase tracking-wider py-2 px-4 rounded-xl text-purple-200 transition"
                                   style="background: rgba(139,92,246,0.2); border: 1px solid rgba(139,92,246,0.35);">
                                    Download Brief File
                                </a>
                            @endif
                            @if($order->result_file)
                                <a href="{{ route('orders.download-result', $order) }}"
                                   class="inline-block font-black uppercase tracking-wider py-2 px-4 rounded-xl text-white transition"
                                   style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                                    Download Result File
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Actions -->
            @if(Auth::user()->hasRole('Admin'))
                <div class="overflow-hidden rounded-3xl p-8 shadow-xl" style="background: rgba(124,58,237,0.2); backdrop-filter: blur(12px); border: 1px solid rgba(139,92,246,0.45);">
                    <h3 class="text-2xl font-black uppercase mb-6 text-white">Admin Actions</h3>

                    <form action="{{ route('orders.update', $order) }}" method="POST" class="mb-8">
                        @csrf
                        @method('PUT')
                        <div class="flex items-end space-x-4">
                            <div class="flex-1">
                                <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Update Status</label>
                                <select name="status" class="w-full rounded-xl p-3 font-bold text-white"
                                        style="background: rgba(13,0,25,0.7); border: 2px solid rgba(139,92,246,0.5);">
                                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Accepted" {{ $order->status == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="In Progress" {{ $order->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Revision" {{ $order->status == 'Revision' ? 'selected' : '' }}>Revision</option>
                                    <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <button type="submit"
                                    class="font-black uppercase tracking-wider py-3 px-8 rounded-xl text-white transition"
                                    style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                                Update
                            </button>
                        </div>
                    </form>

                    <form action="{{ route('orders.upload-result', $order) }}" method="POST" enctype="multipart/form-data"
                          class="pt-8 mt-8" style="border-top: 1px solid rgba(139,92,246,0.35);">
                        @csrf
                        <div class="mb-4">
                            <label class="block font-black uppercase tracking-wider text-sm mb-2 text-purple-200">Upload Result Design (PDF/JPG/PNG)</label>
                            <input type="file" name="result_file"
                                   class="w-full rounded-xl p-2 font-bold text-purple-200"
                                   style="background: rgba(13,0,25,0.5); border: 2px solid rgba(139,92,246,0.4);"
                                   required>
                        </div>
                        <button type="submit"
                                class="w-full font-black uppercase tracking-wider py-3 px-8 rounded-xl text-white transition"
                                style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                            Upload Result
                        </button>
                    </form>
                </div>
            @endif

            <!-- Revision Request (User) -->
            @if(Auth::user()->hasRole('User') && $order->status === 'Revision')
                <div class="overflow-hidden rounded-3xl p-8 shadow-xl"
                     style="background: rgba(239,68,68,0.12); backdrop-filter: blur(12px); border: 1px solid rgba(239,68,68,0.35);">
                    <h3 class="text-2xl font-black uppercase mb-6" style="color: #fca5a5;">Request Revision</h3>
                    <form action="{{ route('orders.request-revision', $order) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block font-black uppercase tracking-wider text-sm mb-2" style="color: #fca5a5;">Revision Notes</label>
                            <textarea name="revision_notes" rows="4"
                                      class="w-full rounded-xl p-3 font-bold text-white"
                                      style="background: rgba(13,0,25,0.6); border: 2px solid rgba(239,68,68,0.4);"
                                      required>{{ $order->revision_notes }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full font-black uppercase tracking-wider py-3 px-8 rounded-xl transition"
                                style="background: rgba(239,68,68,0.7); color: white;">
                            Submit Revision Request
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
