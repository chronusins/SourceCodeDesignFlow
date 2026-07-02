<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @php
                $allOrders   = \App\Models\Order::all();
                $totalOrders = $allOrders->count();
                $pending     = $allOrders->where('status', 'Pending')->count();
                $inProgress  = $allOrders->whereIn('status', ['Accepted', 'In Progress'])->count();
                $completed   = $allOrders->where('status', 'Completed')->count();
                $revision    = $allOrders->where('status', 'Revision')->count();
                $totalServices = \App\Models\Service::count();
                $totalUsers    = \App\Models\User::role('User')->count();
            @endphp

            <!-- Welcome -->
            <div class="rounded-3xl p-8" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl"
                         style="background: linear-gradient(135deg, #7c3aed, #6d28d9);">
                        👑
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-white">Welcome back, {{ Auth::user()->name }}!</h3>
                        <p class="text-purple-300 text-sm">Here's what's happening with DesignFlow today.</p>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['Total Orders',    $totalOrders,   '#8b5cf6', '📋', route('orders.index')],
                    ['Pending',         $pending,        '#f59e0b', '⏳', route('orders.index')],
                    ['In Progress',     $inProgress,     '#3b82f6', '⚙️', route('orders.index')],
                    ['Completed',       $completed,      '#22c55e', '✅', route('orders.index')],
                ] as $stat)
                <a href="{{ $stat[4] }}"
                   class="rounded-2xl p-6 text-center transition group"
                   style="background: rgba(45,27,105,0.4); border: 1px solid rgba(139,92,246,0.25);"
                   onmouseover="this.style.borderColor='{{ $stat[2] }}60'; this.style.boxShadow='0 0 30px {{ $stat[2] }}25'"
                   onmouseout="this.style.borderColor='rgba(139,92,246,0.25)'; this.style.boxShadow='none'">
                    <div class="text-3xl mb-2">{{ $stat[3] }}</div>
                    <div class="text-4xl font-black text-white">{{ $stat[1] }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider mt-2" style="color: {{ $stat[2] }};">{{ $stat[0] }}</div>
                </a>
                @endforeach
            </div>

            <!-- Second Row Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach([
                    ['Total Services', $totalServices, '#a78bfa', '🎨', route('services.index')],
                    ['Revisions',      $revision,       '#fb923c', '🔄', route('orders.index')],
                    ['Users',          $totalUsers,     '#38bdf8', '👤', route('orders.index')],
                ] as $stat)
                <a href="{{ $stat[4] }}"
                   class="rounded-2xl p-5 flex items-center gap-4 transition"
                   style="background: rgba(45,27,105,0.35); border: 1px solid rgba(139,92,246,0.2);"
                   onmouseover="this.style.borderColor='rgba(139,92,246,0.5)'"
                   onmouseout="this.style.borderColor='rgba(139,92,246,0.2)'">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl shrink-0"
                         style="background: rgba(139,92,246,0.2);">{{ $stat[3] }}</div>
                    <div>
                        <div class="text-2xl font-black text-white">{{ $stat[1] }}</div>
                        <div class="text-xs font-bold uppercase tracking-wider" style="color: {{ $stat[2] }};">{{ $stat[0] }}</div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Quick Actions -->
            <div class="rounded-3xl p-8" style="background: rgba(45,27,105,0.4); border: 1px solid rgba(139,92,246,0.3);">
                <h3 class="text-lg font-black uppercase tracking-wider text-white mb-6">Quick Actions</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach([
                        ['📋', 'View Orders',   route('orders.index'),   '#7c3aed'],
                        ['🎨', 'Services',      route('services.index'), '#6d28d9'],
                        ['➕', 'Add Service',   route('services.create'),'#5b21b6'],
                        ['📊', 'Activity Logs', route('logs.index'),     '#4c1d95'],
                    ] as $action)
                    <a href="{{ $action[2] }}"
                       class="flex flex-col items-center justify-center gap-2 p-5 rounded-2xl text-white font-bold uppercase tracking-wider text-sm text-center transition"
                       style="background: linear-gradient(135deg, {{ $action[3] }}, rgba(30,0,64,0.8)); border: 1px solid rgba(139,92,246,0.3);"
                       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 30px rgba(124,58,237,0.4)'"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <span class="text-3xl">{{ $action[0] }}</span>
                        <span>{{ $action[1] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
