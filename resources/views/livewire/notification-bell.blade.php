<div class="relative">
    <button wire:click="toggleDropdown" type="button" 
            class="relative w-9 h-9 rounded-full bg-surface-container-high border border-secondary-container flex items-center justify-center hover:bg-surface-container transition-colors" 
            title="Notifikasi Sistem">
        <span class="material-symbols-outlined text-primary text-[19px]">notifications</span>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center shadow-sm">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    @if($isOpen)
        <div class="absolute right-0 mt-2 w-80 bg-surface-container-lowest rounded-2xl border border-secondary-container shadow-2xl z-50 overflow-hidden text-xs">
            <div class="px-4 py-3 bg-surface-container-low border-b border-secondary-container/60 flex items-center justify-between">
                <span class="font-bold text-primary">Notifikasi ({{ $unreadCount }} belum dibaca)</span>
                @if($unreadCount > 0)
                    <button wire:click="markAllAsRead" type="button" class="text-[11px] font-semibold text-primary hover:underline">
                        Tandai Semua Dibaca
                    </button>
                @endif
            </div>

            <div class="max-h-80 overflow-y-auto divide-y divide-secondary-container/40">
                @forelse($notifications as $notif)
                    <button wire:click="markReadAndNavigate({{ $notif->id }})" type="button" 
                            class="w-full text-left p-3.5 hover:bg-surface-container-low transition-colors {{ is_null($notif->read_at) ? 'bg-secondary-container/20' : '' }}">
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-bold text-on-surface leading-snug">{{ $notif->title }}</span>
                            @if(is_null($notif->read_at))
                                <span class="w-2 h-2 rounded-full bg-primary shrink-0 mt-1"></span>
                            @endif
                        </div>
                        <p class="text-[11px] text-on-surface-variant mt-1 leading-relaxed">{{ $notif->message }}</p>
                        <span class="text-[10px] text-secondary mt-1.5 block">{{ $notif->created_at->diffForHumans() }}</span>
                    </button>
                @empty
                    <div class="p-6 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-2xl text-outline-variant block mb-1">notifications_off</span>
                        <span>Belum ada notifikasi.</span>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>
