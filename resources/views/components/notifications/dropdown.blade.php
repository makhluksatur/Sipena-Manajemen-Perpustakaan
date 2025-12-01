@props(['notifications'])

<div x-data="{ 
    open: false, 
    unreadCount: {{ $notifications->where('is_read', 0)->count() }},
    markRead() {
        this.open = !this.open;
        if (this.open && this.unreadCount > 0) {
            
            this.unreadCount = 0; 

            fetch('{{ route('notifications.markRead') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            }).then(response => {
                if (!response.ok) {
                    console.error('Gagal update notifikasi ke server.');
                }
            }).catch(error => {
                console.error('Error koneksi:', error);
            });
        }
    }
} class="relative">
    
    <button @click="markRead()" class="relative p-2 text-gray-400 hover:text-white transition rounded-full hover:bg-gray-800 focus:outline-none">
        <i class="fa-solid fa-bell text-xl"></i>
        <span x-show="unreadCount > 0" 
              x-transition.scale.origin.center
              class="absolute top-1 right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span x-text="unreadCount" class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-[#0f172a] text-[9px] font-bold text-white items-center justify-center"></span>
        </span>
    </button>

    <div x-show="open" 
         @click.outside="open = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-3 w-96 bg-[#1e293b] rounded-2xl shadow-2xl border border-gray-700 overflow-hidden z-50 origin-top-right"
         style="display: none;">
        
        <div class="px-5 py-4 border-b border-gray-700 flex justify-between items-center bg-[#111827]">
            <h3 class="font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-bell text-yellow-500"></i> Notifikasi
            </h3>
            <span x-show="unreadCount > 0" class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-lg">Baru</span>
        </div>

        <div class="max-h-[400px] overflow-y-auto custom-scrollbar p-2 bg-[#1e293b]">
            @forelse($notifications as $notif)
                <div class="p-3 mb-2 rounded-xl border border-gray-700/50 hover:bg-gray-800 transition group flex gap-3 items-start">
                    
                    <div class="flex-shrink-0 mt-1">
                        @php
                            $iconColor = match($notif->type) {
                                'success' => 'text-green-500 bg-green-500/20 border-green-500/30',
                                'warning' => 'text-yellow-500 bg-yellow-500/20 border-yellow-500/30',
                                'danger' => 'text-red-500 bg-red-500/20 border-red-500/30',
                                default => 'text-blue-500 bg-blue-500/20 border-blue-500/30'
                            };
                            $iconClass = match($notif->type) {
                                'success' => 'fa-check',
                                'warning' => 'fa-triangle-exclamation',
                                'danger' => 'fa-circle-exclamation',
                                default => 'fa-info'
                            };
                        @endphp
                        <div class="w-8 h-8 rounded-full flex items-center justify-center border {{ $iconColor }}">
                            <i class="fa-solid {{ $iconClass }} text-xs"></i>
                        </div>
                    </div>

                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-[10px] text-gray-400 font-mono">{{ $notif->created_at->diffForHumans() }}</span>
                            @if(!$notif->is_read)
                                <span x-show="unreadCount > 0" class="w-2 h-2 rounded-full bg-red-500"></span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-200 leading-snug">
                            {{ $notif->message }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500 text-xs">Tidak ada notifikasi.</div>
            @endforelse
        </div>
    </div>
</div>