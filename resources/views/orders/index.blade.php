<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            @if(Auth::user()->hasRole('Admin'))
                All Orders
            @else
                My Orders
            @endif
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="p-4 rounded-xl font-bold uppercase tracking-wider text-sm"
                     style="background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac;" role="alert">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- Stat Cards -->
            @php
                $total     = $orders->count();
                $pending   = $orders->where('status', 'Pending')->count();
                $inProgress= $orders->whereIn('status', ['Accepted','In Progress'])->count();
                $completed = $orders->where('status', 'Completed')->count();
                $revision  = $orders->where('status', 'Revision')->count();
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach([
                    ['Total', $total,      '#8b5cf6', '📋'],
                    ['Pending',   $pending,    '#f59e0b', '⏳'],
                    ['In Progress',$inProgress,'#3b82f6', '⚙️'],
                    ['Completed', $completed,  '#22c55e', '✅'],
                ] as $stat)
                <div class="rounded-2xl p-5 text-center"
                     style="background: rgba(45,27,105,0.4); border: 1px solid rgba(139,92,246,0.25);">
                    <div class="text-2xl mb-1">{{ $stat[3] }}</div>
                    <div class="text-3xl font-black text-white">{{ $stat[1] }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider mt-1" style="color: {{ $stat[2] }};">{{ $stat[0] }}</div>
                </div>
                @endforeach
            </div>

            <!-- Admin Quick Actions -->
            @if(Auth::user()->hasRole('Admin'))
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('services.index') }}"
                       class="inline-flex items-center gap-2 font-bold uppercase tracking-wider py-2.5 px-5 rounded-xl text-white text-sm transition"
                       style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.35);">
                        🎨 Manage Services
                    </a>
                    <a href="{{ route('logs.index') }}"
                       class="inline-flex items-center gap-2 font-bold uppercase tracking-wider py-2.5 px-5 rounded-xl text-purple-200 text-sm transition"
                       style="background: rgba(139,92,246,0.2); border: 1px solid rgba(139,92,246,0.35);">
                        📋 Activity Logs
                    </a>
                </div>
            @else
                <div class="flex justify-end">
                    <a href="{{ route('services.index') }}"
                       class="inline-flex items-center gap-2 font-bold uppercase tracking-wider py-2.5 px-6 rounded-xl text-white text-sm"
                       style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                        + New Order
                    </a>
                </div>
            @endif

            <!-- Orders Table -->
            <div class="overflow-hidden rounded-3xl shadow-2xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <div class="p-6 sm:p-8">
                    <h3 class="text-xl font-black uppercase tracking-wider text-white mb-6">
                        {{ Auth::user()->hasRole('Admin') ? 'All Orders' : 'Your Orders' }}
                    </h3>

                    @if($orders->isEmpty())
                        <div class="text-center py-16">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-xl font-bold uppercase text-purple-400 mb-2">No orders yet.</p>
                            <p class="text-purple-500 text-sm mb-8">Start by exploring our services below.</p>
                            <a href="{{ route('services.index') }}"
                               class="inline-block font-black uppercase px-8 py-3 rounded-xl text-white transition"
                               style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                                Browse Services →
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr style="background: rgba(124,58,237,0.2); border-bottom: 2px solid rgba(139,92,246,0.4);">
                                        <th class="p-4 font-black uppercase tracking-wider text-purple-200 text-sm">#ID</th>
                                        @if(Auth::user()->hasRole('Admin'))
                                            <th class="p-4 font-black uppercase tracking-wider text-purple-200 text-sm">Customer</th>
                                        @endif
                                        <th class="p-4 font-black uppercase tracking-wider text-purple-200 text-sm">Service</th>
                                        <th class="p-4 font-black uppercase tracking-wider text-purple-200 text-sm">Status</th>
                                        <th class="p-4 font-black uppercase tracking-wider text-right text-purple-200 text-sm">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        @php
                                            $statusStyles = [
                                                'Pending'     => 'background: rgba(245,158,11,0.15); border: 1px solid rgba(245,158,11,0.4); color: #fcd34d;',
                                                'Accepted'    => 'background: rgba(59,130,246,0.15); border: 1px solid rgba(59,130,246,0.4); color: #93c5fd;',
                                                'In Progress' => 'background: rgba(139,92,246,0.2); border: 1px solid rgba(139,92,246,0.5); color: #c4b5fd;',
                                                'Revision'    => 'background: rgba(251,146,60,0.15); border: 1px solid rgba(251,146,60,0.4); color: #fdba74;',
                                                'Completed'   => 'background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac;',
                                                'Cancelled'   => 'background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;',
                                            ];
                                            $style = $statusStyles[$order->status] ?? 'background: rgba(139,92,246,0.15); color: #c4b5fd;';
                                        @endphp
                                        <tr class="transition" style="border-bottom: 1px solid rgba(139,92,246,0.12);"
                                            onmouseover="this.style.background='rgba(124,58,237,0.1)'"
                                            onmouseout="this.style.background='transparent'">
                                            <td class="p-4 font-bold text-purple-300">#{{ $order->id }}</td>
                                            @if(Auth::user()->hasRole('Admin'))
                                                <td class="p-4 font-semibold text-white">{{ $order->user->name }}</td>
                                            @endif
                                            <td class="p-4 font-semibold text-white">{{ $order->service->name }}</td>
                                            <td class="p-4">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"
                                                      style="{{ $style }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="p-4 text-right">
                                                <a href="{{ route('orders.show', $order) }}"
                                                   class="inline-flex items-center gap-1 font-bold uppercase hover:text-white transition text-purple-300 text-sm">
                                                    View →
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
