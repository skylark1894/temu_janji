<div class="w-full flex flex-col">
    <!-- Subtle Ambient Glow -->
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 right-1/4 w-[700px] h-[500px] bg-secondary-container/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Editorial Intro Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[16px] text-primary fill-1">calendar_month</span>
                        <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Smart Scheduling Atelier</span>
                    </div>
                    <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-[1.1]">
                        Cegah Double-Booking dengan Pengaturan Kalender Pintar &amp; Otomatis
                    </h1>
                    <p class="font-body-lg text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                        Sinkronisasi kalender studio multi-arah dengan Google Calendar, Apple iCal, dan Microsoft Outlook. Dilengkapi buffer time pemulihan pasca-acara dan pembatasan kuota bulanan.
                    </p>
                </div>

                <!-- Sync Integration Status Badges -->
                <div class="flex flex-wrap lg:flex-col gap-2.5 shrink-0">
                    <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm text-xs">
                        <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" alt="Google Calendar" class="w-5 h-5 object-contain">
                        <span class="font-semibold text-on-surface">Google Calendar</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-600/10 text-emerald-700 font-bold text-[10px]">Aktif</span>
                    </div>
                    <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm text-xs">
                        <span class="material-symbols-outlined text-base text-primary">calendar_month</span>
                        <span class="font-semibold text-on-surface">Apple iCal (iOS / macOS)</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-600/10 text-emerald-700 font-bold text-[10px]">Aktif</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feedback Alerts -->
        @if($successMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                        <span class="font-medium">{{ $successMessage }}</span>
                    </div>
                    <button wire:click="$set('successMessage', null)" class="text-emerald-700 hover:text-emerald-900">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            </div>
        @endif

        @if($errorMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-amber-700">lock</span>
                        <span class="font-medium">{{ $errorMessage }}</span>
                    </div>
                    <button wire:click="$set('errorMessage', null)" class="text-amber-700 hover:text-amber-900">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Main Calendar & Configuration Grid -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Interactive Calendar Workbench (8 cols) -->
                <div class="lg:col-span-8 bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-md space-y-6">
                    
                    <!-- Month Navigation Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-outline-variant/30">
                        <div>
                            <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold block">Eksplorasi Kalender Interaktif</span>
                            <h2 class="font-headline-sm text-2xl font-serif font-bold text-on-surface capitalize">{{ $monthName }}</h2>
                        </div>

                        <div class="flex items-center gap-2">
                            <button wire:click="prevMonth" type="button" class="p-2 rounded-xl border border-outline-variant/40 hover:bg-surface-container-low transition-colors text-on-surface flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">chevron_left</span>
                            </button>
                            <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-surface-container-low">{{ $monthName }}</span>
                            <button wire:click="nextMonth" type="button" class="p-2 rounded-xl border border-outline-variant/40 hover:bg-surface-container-low transition-colors text-on-surface flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">chevron_right</span>
                            </button>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="flex flex-wrap items-center gap-4 text-xs text-on-surface-variant pt-1">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-full bg-emerald-600/20 border border-emerald-600"></span>
                            <span>Tersedia</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-full bg-primary text-white flex items-center justify-center text-[9px] font-bold">&bull;</span>
                            <span class="font-semibold text-on-surface">Reservasi Terkunci</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-full bg-amber-500/20 border border-amber-500"></span>
                            <span>Buffer Time</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-full bg-neutral-300"></span>
                            <span>Blokir Studio</span>
                        </div>
                    </div>

                    <!-- Calendar Grid Header -->
                    <div class="grid grid-cols-7 gap-2 text-center text-xs font-bold uppercase tracking-wider text-secondary pt-2">
                        <div class="py-2">Sen</div>
                        <div class="py-2">Sel</div>
                        <div class="py-2">Rab</div>
                        <div class="py-2">Kam</div>
                        <div class="py-2">Jum</div>
                        <div class="py-2 text-primary font-black">Sab</div>
                        <div class="py-2 text-primary font-black">Min</div>
                    </div>

                    <!-- Calendar Days Grid -->
                    <div class="grid grid-cols-7 gap-2">
                        @foreach($calendarDays as $cell)
                            @if(is_null($cell))
                                <div class="min-h-[72px] sm:min-h-[88px] rounded-xl bg-surface-container-low/30 border border-transparent"></div>
                            @else
                                <div wire:click="toggleDate('{{ $cell['date'] }}')" 
                                     class="cursor-pointer min-h-[72px] sm:min-h-[88px] p-2 rounded-xl border transition-all flex flex-col justify-between relative group
                                     {{ $cell['status'] === 'booked' ? 'bg-primary text-white border-primary shadow-sm' : '' }}
                                     {{ $cell['status'] === 'blocked' ? 'bg-neutral-200 text-neutral-600 border-neutral-300' : '' }}
                                     {{ $cell['status'] === 'available' ? 'bg-surface-container-lowest border-outline-variant/20 hover:border-primary/40 hover:bg-surface-container-low' : '' }}
                                ">
                                    <div class="flex items-center justify-between">
                                        <span class="font-serif font-bold text-sm {{ $cell['status'] === 'booked' ? 'text-white' : 'text-on-surface' }}">
                                            {{ $cell['day'] }}
                                        </span>
                                        @if($cell['isToday'])
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        @endif
                                    </div>

                                    @if($cell['status'] === 'booked')
                                        <div class="mt-1">
                                            <span class="block text-[10px] font-bold leading-tight truncate text-primary-fixed">
                                                {{ $cell['label'] ?? 'Terpesan' }}
                                            </span>
                                            <span class="text-[9px] opacity-80 uppercase tracking-tighter">Terkunci Order</span>
                                        </div>
                                    @elseif($cell['status'] === 'blocked')
                                        <div class="mt-1">
                                            <span class="block text-[10px] font-medium leading-tight truncate text-neutral-700">
                                                Diblokir
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="pt-2 text-xs text-on-surface-variant flex items-center justify-between border-t border-outline-variant/20">
                        <span class="italic text-[11px]">&bull; Klik tanggal mana saja untuk membuka / memblokir slot reservasi secara instan.</span>
                        <span class="text-xs font-semibold text-primary">Tersimpan Otomatis</span>
                    </div>
                </div>

                <!-- Right: Quota & Buffer Controls (4 cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Monthly Quota Meter -->
                    <div class="p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                            <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Kapasitas Produksi</span>
                            <span class="material-symbols-outlined text-primary text-base">tune</span>
                        </div>

                        <div>
                            <span class="text-xs text-on-surface-variant">Manajemen Kuota Bulanan</span>
                            <div class="flex items-baseline justify-between mt-1">
                                <h3 class="font-serif font-bold text-2xl text-on-surface">{{ $bookedDaysCount }} dari {{ $monthlyQuota }} Kuota Pengantin</h3>
                                <span class="text-xs font-bold text-primary">{{ round(($bookedDaysCount / $monthlyQuota) * 100) }}% Terisi</span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all duration-500" style="width: {{ min(100, ($bookedDaysCount / $monthlyQuota) * 100) }}%"></div>
                        </div>

                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Membatasi jumlah klien bulanan memastikan setiap pasangan mendapatkan perhatian dan eksekusi visual berstandar tinggi.
                        </p>
                    </div>

                    <!-- Buffer Time Automatic Recovery -->
                    <div class="p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-800">
                                <span class="material-symbols-outlined text-xl">hourglass_top</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-on-surface">Buffer Time Otomatis</h4>
                                <p class="text-[11px] text-secondary">Jeda Pemulihan Pasca-Acara</p>
                            </div>
                        </div>

                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Sistem secara cerdas memberikan jeda 1 hari (H+1) setelah acara resepsi besar untuk pemulihan kru dan perawatan gaun/peralatan kamera.
                        </p>

                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 flex items-center justify-between">
                            <span class="text-xs font-semibold text-on-surface">Jeda H+1 Pasca-Acara:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600/10 text-emerald-800">Aktif Otomatis</span>
                        </div>
                    </div>

                    <!-- Sync Concierge Card -->
                    <div class="p-6 rounded-3xl bg-gradient-to-br from-secondary-container/40 to-surface-container-high border border-secondary-container space-y-3">
                        <div class="flex items-center gap-2 text-primary font-bold text-sm">
                            <span class="material-symbols-outlined text-base">sync_saved_locally</span>
                            <span>Integrasi Kalender Multi-Platform</span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Jika Anda menambahkan agenda pribadi di Google Calendar atau Outlook, kalender Temu Janji otomatis memblokir jam tersebut agar calon pengantin tidak memilih waktu yang bertabrakan.
                        </p>
                    </div>

                </div>

            </div>
        </section>
    </div>
</div>

