@php
    $unreadCount = \App\Models\Notification::where('user_id', Auth::id())
        ->where('is_read', false)
        ->count();

    $notifications = \App\Models\Notification::where('user_id', Auth::id())
        ->where('is_read', false)
        ->orderBy('created_at', 'DESC')
        ->limit(10)
        ->get();

    $getRoleDisplay = function ($role) {
        if (!$role) return 'Tamu';
        return ucwords(str_replace(['_', '-'], ' ', $role));
    };

    $userRole = Auth::user()->role ?? null;
@endphp


    <nav class="border-b border-gray-800 bg-[#0f172a]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            
            <div class="flex items-center gap-10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/40 transition group-hover:scale-105">S</div>
                    <span class="font-bold text-xl tracking-wide text-white">Sipena<span class="text-blue-500">Library</span></span>
                </a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-white text-sm font-bold border-b-2 border-blue-500 pb-1">Dashboard</a>
                    <a href="{{ route('katalog') }}" class="text-gray-400 hover:text-white text-sm font-medium transition pb-1 hover:border-b-2 hover:border-gray-600">Katalog Buku</a>
                </div>
            </div>

            <div class="relative" x-data="{ openProfile: false }">
                <div class="flex items-center gap-3 cursor-pointer group" @click="openProfile = !openProfile">
                    <div class="text-right hidden md:block leading-tight">
                        <div class="text-sm font-bold text-white group-hover:text-blue-400 transition">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-400">{{ $getRoleDisplay($userRole) }}</div>
                    </div>

                    <button class="h-10 w-10 rounded-full border-2 border-gray-600 group-hover:border-blue-500 flex items-center justify-center text-gray-300 font-bold bg-[#1e293b] overflow-hidden transition shadow-md">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </button>
                </div>

                <div x-show="openProfile" 
                      @click.outside="openProfile = false"
                      x-transition:enter="transition ease-out duration-100"
                      x-transition:enter-start="opacity-0 scale-95"
                      x-transition:enter-end="opacity-100 scale-100"
                      x-transition:leave="transition ease-in duration-75"
                      x-transition:leave-start="opacity-100 scale-100"
                      x-transition:leave-end="opacity-0 scale-95"
                      class="absolute right-0 top-12 mt-2 w-56 bg-[#1e293b] rounded-xl shadow-xl border border-gray-700 py-2 z-50 origin-top-right"
                      style="display: none;">

                    <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition group">
                        <i class="fa-solid fa-user-gear mr-3 text-gray-500 group-hover:text-blue-400"></i> Pengaturan Akun
                    </a>
                    
                    <div class="border-t border-gray-700 my-1"></div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition group rounded-b-xl">
                            <i class="fa-solid fa-right-from-bracket mr-3 text-red-500/70 group-hover:text-red-400"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

<script>
function markNotificationsAsRead() {
    fetch("{{ route('notifications.markRead') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json",
        },
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let badge = document.getElementById("notif-badge");
            if (badge) badge.remove();
        }
    });
}
</script>