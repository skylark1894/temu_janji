<div class="w-full flex flex-col">
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-gradient-to-b from-primary-fixed/25 via-secondary-container/15 to-transparent blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[16px] text-primary fill-1">auto_awesome</span>
                        <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Pipeline Eksklusif Mitra Atelier (FR-29)</span>
                    </div>
                    <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-[1.1]">
                        Kelola Reservasi Pengantin Tanpa Meleset dalam Satu Alur Kerja Cepat
                    </h1>
                    <p class="font-body-lg text-base text-on-surface-variant max-w-2xl leading-relaxed">
                        Konfirmasi atau tolak item pesanan pengantin Anda, pantau status pembayaran DP Escrow dan pelunasan, serta tandai layanan selesai saat acara terlaksana.
                    </p>
                </div>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 pt-6 overflow-x-auto pb-1">
                <button wire:click="setFilter('all')" type="button" class="px-4 py-2 rounded-full text-xs flex items-center gap-2 border {{ $activeFilter === 'all' ? 'bg-secondary-container text-on-secondary-container font-semibold border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/30' }}">
                    <span>Semua Item</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-primary text-white font-bold">{{ $countAll }}</span>
                </button>
                <button wire:click="setFilter('pending')" type="button" class="px-4 py-2 rounded-full text-xs flex items-center gap-2 border {{ $activeFilter === 'pending' ? 'bg-secondary-container text-on-secondary-container font-semibold border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/30' }}">
                    <span>Menunggu Konfirmasi</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-600 text-white font-bold">{{ $countPending }}</span>
                </button>
                <button wire:click="setFilter('confirmed')" type="button" class="px-4 py-2 rounded-full text-xs flex items-center gap-2 border {{ $activeFilter === 'confirmed' ? 'bg-secondary-container text-on-secondary-container font-semibold border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/30' }}">
                    <span>Dikonfirmasi</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-700 text-white font-bold">{{ $countConfirmed }}</span>
                </button>
                <button wire:click="setFilter('completed')" type="button" class="px-4 py-2 rounded-full text-xs flex items-center gap-2 border {{ $activeFilter === 'completed' ? 'bg-secondary-container text-on-secondary-container font-semibold border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/30' }}">
                    <span>Selesai</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-primary text-white font-bold">{{ $countCompleted }}</span>
                </button>
                <button wire:click="setFilter('rejected')" type="button" class="px-4 py-2 rounded-full text-xs flex items-center gap-2 border {{ $activeFilter === 'rejected' ? 'bg-secondary-container text-on-secondary-container font-semibold border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/30' }}">
                    <span>Ditolak</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-red-600 text-white font-bold">{{ $countRejected }}</span>
                </button>
            </div>
        </section>

        @if($successMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                        <span class="font-medium">{{ $successMessage }}</span>
                    </div>
                    <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
                </div>
            </div>
        @endif

        @if($errorMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-700">error</span>
                        <span class="font-medium">{{ $errorMessage }}</span>
                    </div>
                    <button wire:click="$set('errorMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
                </div>
            </div>
        @endif

        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-6">
                    @forelse($orderItems as $item)
                        @php $order = $item->order; @endphp
                        <div class="p-6 md:p-8 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-md space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-outline-variant/20">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center text-primary font-serif font-bold text-base shrink-0">
                                        {{ substr($order?->couple_name ?? 'TJ', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-serif text-lg font-bold text-on-surface">{{ $order?->couple_name }}</h3>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                                {{ $item->status === 'completed' ? 'bg-emerald-600/15 text-emerald-800' : ($item->status === 'rejected' || $item->status === 'cancelled' ? 'bg-red-100 text-red-700' : ($item->status === 'confirmed' ? 'bg-primary/15 text-primary' : 'bg-amber-500/15 text-amber-800')) }}">
                                                Item: {{ $item->status }}
                                            </span>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-surface-container text-on-surface-variant">
                                                Order: {{ $order?->status_label }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-on-surface-variant mt-1">
                                            {{ $item->package?->name }} &bull; Order #{{ $order?->order_number }} &bull; {{ $order?->event_location }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="text-[11px] uppercase tracking-wider text-secondary font-semibold">Nilai Item (Komisi Terkunci {{ $item->commission_rate }}%)</p>
                                    <p class="text-xl text-primary font-serif font-bold">{{ $item->formatted_price }}</p>
                                    <span class="text-[11px] text-emerald-800 font-medium">
                                        Estimasi Bersih: Rp {{ number_format($item->price * (1 - ($item->commission_rate / 100)), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 text-xs">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Tanggal Acara</span>
                                    <span class="font-semibold text-on-surface">{{ $order?->event_date?->format('d F Y') }}</span>
                                    <span class="block text-on-surface-variant text-[11px]">{{ $order?->guest_count }} Tamu</span>
                                </div>
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Status Pembayaran Klien</span>
                                    <span class="font-semibold {{ in_array($order?->status, ['dp_paid', 'fully_paid', 'completed']) ? 'text-emerald-800' : 'text-amber-700' }}">
                                        {{ $order?->status_label }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Kontak Pemesan</span>
                                    <span class="font-semibold text-on-surface block">{{ $order?->email }}</span>
                                    <span class="text-on-surface-variant text-[11px]">{{ $order?->phone }}</span>
                                </div>
                            </div>

                            @if($item->status === 'rejected' && $item->rejection_reason)
                                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
                                    <strong>Alasan Penolakan:</strong> {{ $item->rejection_reason }}
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <button wire:click="openBriefModal({{ $item->id }})" type="button" class="px-4 py-2 rounded-xl border border-outline-variant/40 bg-surface-container-low hover:bg-surface-container text-xs font-semibold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-sm text-primary">description</span>
                                    <span>Lihat Brief Acara</span>
                                </button>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if($item->status === 'pending' && $order?->status !== 'cancelled')
                                        <button wire:click="openRejectModal({{ $item->id }})" type="button" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-red-700 hover:bg-red-50">
                                            Tolak Item
                                        </button>
                                        <button wire:click="acceptItem({{ $item->id }})" type="button" class="px-5 py-2 rounded-xl text-xs font-semibold bg-primary text-on-primary hover:bg-neutral-800 shadow-sm flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-sm">check</span>
                                            <span>Konfirmasi Layanan</span>
                                        </button>
                                    @elseif($item->status === 'confirmed' && $order?->status === 'fully_paid')
                                        <button wire:click="completeItem({{ $item->id }})" type="button" class="px-5 py-2 rounded-xl text-xs font-semibold bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-sm">task_alt</span>
                                            <span>Tandai Selesai Acara</span>
                                        </button>
                                    @elseif($item->status === 'completed')
                                        <span class="px-3.5 py-1.5 rounded-xl bg-emerald-600/15 text-emerald-800 text-xs font-bold flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">check_circle</span>
                                            <span>Layanan Selesai</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center rounded-2xl bg-surface-container-lowest border border-outline-variant/30 space-y-3">
                            <span class="material-symbols-outlined text-5xl text-outline-variant block">inbox</span>
                            <h3 class="font-serif font-bold text-lg text-on-surface">Tidak ada item pesanan</h3>
                            <p class="text-xs text-on-surface-variant">Pesanan yang masuk dari pengantin untuk toko Anda akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="lg:col-span-4 space-y-6">
                    <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-3">
                        <h4 class="font-bold text-sm text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">verified_user</span>
                            <span>Alur Pesanan &amp; Penguncian Jadwal</span>
                        </h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Setelah calon pengantin membayar DP 30% via Midtrans, tanggal acara pada kalender Anda terkunci otomatis (BR-08). Komisi transaksi Anda dikunci sesuai tarif paket langganan saat pesanan dibuat (BM 4.1).
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Reject Reason Modal (FR-29 / BR-09) -->
    @if($rejectModalItemId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-4 border border-outline-variant/30 shadow-2xl">
                <h3 class="font-serif font-bold text-lg text-on-surface">Tolak Item Pesanan (FR-29)</h3>
                <p class="text-xs text-on-surface-variant">Penolakan akan membuka kembali slot tanggal Anda dan mengirim notifikasi ke pelanggan &amp; Admin (BR-09).</p>
                <textarea wire:model.defer="rejectionReason" rows="3" placeholder="Tuliskan alasan penolakan (min. 5 karakter)..." class="w-full p-3 rounded-xl bg-surface-container-low border border-outline-variant/40 text-xs"></textarea>
                @error('rejectionReason') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('rejectModalItemId', null)" type="button" class="px-4 py-2 rounded-xl border border-outline-variant/40 text-xs font-semibold">Batal</button>
                    <button wire:click="confirmRejectItem" type="button" class="px-5 py-2 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Konfirmasi Tolak</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Brief Modal -->
    @if($selectedItemForBrief)
        @php $briefOrder = $selectedItemForBrief->order; @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-5 border border-outline-variant/30 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/30">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-primary">Brief Pesanan #{{ $briefOrder?->order_number }}</span>
                        <h3 class="font-serif font-bold text-xl text-on-surface">{{ $briefOrder?->couple_name }}</h3>
                    </div>
                    <button wire:click="closeBriefModal" class="p-2 text-on-surface-variant hover:text-on-surface rounded-full"><span class="material-symbols-outlined">close</span></button>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="p-4 rounded-xl bg-surface-container-low space-y-1.5">
                        <div class="flex justify-between"><span>Paket Dipesan:</span><strong>{{ $selectedItemForBrief->package?->name }}</strong></div>
                        <div class="flex justify-between"><span>Tanggal Acara:</span><strong>{{ $briefOrder?->event_date?->format('d F Y') }}</strong></div>
                        <div class="flex justify-between"><span>Lokasi:</span><strong>{{ $briefOrder?->event_location }}</strong></div>
                        <div class="flex justify-between"><span>Estimasi Tamu:</span><strong>{{ $briefOrder?->guest_count }} Pax</strong></div>
                    </div>
                    <div class="p-3 rounded-xl bg-surface-container-low italic">
                        "{{ $briefOrder?->notes ?: 'Tidak ada catatan tambahan.' }}"
                    </div>
                </div>
                <div class="flex justify-end">
                    <button wire:click="closeBriefModal" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
