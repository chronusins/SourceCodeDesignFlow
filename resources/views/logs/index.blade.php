<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            {{ __('Activity Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl p-8 shadow-2xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <h3 class="text-3xl font-black uppercase mb-8 text-white">System Logs</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr style="background: rgba(124,58,237,0.25); border-bottom: 2px solid rgba(139,92,246,0.4);">
                                <th class="p-4 font-black uppercase tracking-wider text-purple-200">Time</th>
                                <th class="p-4 font-black uppercase tracking-wider text-purple-200">User</th>
                                <th class="p-4 font-black uppercase tracking-wider text-purple-200">Action</th>
                                <th class="p-4 font-black uppercase tracking-wider text-purple-200">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr class="transition" style="border-bottom: 1px solid rgba(139,92,246,0.12);"
                                    onmouseover="this.style.background='rgba(124,58,237,0.1)'"
                                    onmouseout="this.style.background='transparent'">
                                    <td class="p-4 font-bold text-sm text-purple-300">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                    <td class="p-4 font-bold text-white">{{ $log->user ? $log->user->name : 'System' }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-black uppercase text-white"
                                              style="background: linear-gradient(135deg, #7c3aed, #6d28d9);">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="p-4 font-semibold text-purple-300">{{ $log->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
