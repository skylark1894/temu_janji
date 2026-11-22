<div class="max-w-6xl mx-auto px-6 lg:px-12 py-10 space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-secondary-container/60 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-secondary block mb-1">Portal Pengantin (FR-24 s/d FR-36)</span>
            <h1 class="font-headline-lg text-2xl sm:text-3xl font-serif font-bold text-primary">Pesanan &amp; Pembayaran Saya</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Pantau status konfirmasi tiap vendor, lakukan pembayaran DP atau pelunasan sebelum H-7, dan tulis ulasan terverifikasi.</p>
        </div>

        <a href="{{ route('vendor.catalog') }}" class="px-5 py-2.5 rounded-full bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors inline-flex items-center gap-2 shrink-0">
            <span class="material-symbols-outlined text-base">add</span>
            <span>Pesan Vendor Lain</span>
        </a>
    </div>

    <!-- Flash Alerts -->
    @if($statusMessage)
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-medium">
                <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                <span>{{ $statusMessage }}</span>
            </div>
            <button wire:click="$set('statusMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    @if($errorMessage)
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-xs sm:text-sm flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-medium">
                <span class="material-symbols-outlined text-red-600">error</span>
                <span>{{ $errorMessage }}</span>
            </div>
            <button wire:click="$set('errorMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <!-- Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        @foreach(['all' => 'Semua', 'pending' => 'Menunggu DP', 'dp_paid' => 'DP Terbayar', 'fully_paid' => 'Lunas', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
            <button wire:click="setFilter('{{ $key }}')" type="button" 
                    class="px-4 py-2 rounded-full border font-semibold transition-all shrink-0 {{ $filterStatus === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-secondary-container hover:bg-surface-container-low' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Orders List -->
    <div class="space-y-6">
        @forelse($orders as $order)
            <div class="bg-surface-container-lowest rounded-3xl border border-secondary-container/80 p-6 sm:p-8 shadow-sm space-y-6">
                <!-- Top Summary Row -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-secondary-container/50">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-bold text-sm text-primary">#{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold 
                                {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($order->status === 'cancelled' || $order->status === 'expired' ? 'bg-red-100 text-red-800' : 'bg-secondary-container text-on-secondary-container') }}">
                                {{ $order->status_label }}
                            </span>
                            @if($order->refund_status === 'pending_manual_refund')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">Refund Diproses Manual oleh Admin</span>
                            @elseif($order->refund_status === 'refunded')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Dana Telah Di-refund</span>
                            @endif
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1 flex flex-wrap items-center gap-2">
                            <span>Acara: <strong class="text-primary">{{ $order->event_date->format('d M Y') }}</strong></span>
                            <span>&bull;</span>
                            <span>{{ $order->event_location }}</span>
                            <span>&bull;</span>
                            <span>{{ $order->guest_count }} Tamu</span>
                        </p>
                        @if($order->canPayDp() && $order->expires_at)
                            <p class="text-[11px] text-amber-800 font-medium mt-1">Batas bayar DP (BR-07): {{ $order->expires_at->format('d M Y H:i') }}</p>
                        @elseif($order->canPayFinal() && $order->final_payment_due_at)
                            <p class="text-[11px] text-primary font-medium mt-1">Jatuh tempo pelunasan paling lambat H-7 (BR-06): {{ $order->final_payment_due_at->format('d M Y') }}</p>
                        @endif
                    </div>

                    <div class="text-left sm:text-right">
                        <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Total Pesanan</span>
                        <span class="font-serif font-bold text-2xl text-primary">{{ $order->formatted_total }}</span>
                        <div class="text-[11px] text-on-surface-variant mt-0.5">
                            DP (30%): <strong>{{ $order->formatted_dp }}</strong> &bull; Sisa (70%): <strong>{{ $order->formatted_remaining }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Order Items per Vendor -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-secondary">Rincian Item Vendor</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($order->items as $item)
                            <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/60 flex flex-col justify-between gap-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">{{ $item->category?->name ?? 'Layanan' }}</span>
                                        <h5 class="font-serif font-bold text-sm text-primary">{{ $item->vendor?->name ?? 'Vendor' }}</h5>
                                        <p class="text-xs text-on-surface-variant">{{ $item->package?->name }}</p>
                                    </div>
                                    <span class="font-serif font-bold text-sm text-primary shrink-0">{{ $item->formatted_price }}</span>
                                </div>

                                @if($item->status === 'rejected')
                                    <div class="p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-[11px] space-y-1">
                                        <span class="font-bold block">Ditolak Vendor: "{{ $item->rejection_reason }}"</span>
                                        <span>BR-09: Admin akan membantu penggantian vendor setara tanpa kehilangan DP Anda.</span>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between pt-2 border-t border-secondary-container/40 text-xs">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $item->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : ($item->status === 'confirmed' ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant')) }}">
                                        Status: {{ $item->status }}
                                    </span>

                                    @if($order->status === 'completed' && !in_array($item->status, ['rejected', 'cancelled']))
                                        @if($item->review)
                                            <span class="text-emerald-700 font-semibold flex items-center gap-1">
                                                <span class="material-symbols-outlined text-sm fill-1">star</span>
                                                Sudah Diulas ({{ $item->review->rating }}/5)
                                            </span>
                                        @else
                                            <button wire:click="openReviewModal({{ $item->id }})" type="button" class="px-3 py-1 rounded-lg bg-primary text-on-primary font-semibold hover:bg-neutral-800 transition-colors">
                                                Beri Rating &amp; Ulasan
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-secondary-container/50">
                    @if($order->canCancel())
                        <button wire:click="openCancelModal({{ $order->id }})" type="button" class="px-4 py-2 rounded-xl border border-red-300 text-red-700 text-xs font-semibold hover:bg-red-50 transition-colors">
                            Batalkan Pesanan
                        </button>
                    @endif

                    @if($order->canPayDp())
                        <button wire:click="initiatePayment({{ $order->id }}, 'dp')" type="button" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 shadow-sm">
                            Bayar / Ulangi Pembayaran DP ({{ $order->formatted_dp }})
                        </button>
                    @elseif($order->canPayFinal())
                        <button wire:click="initiatePayment({{ $order->id }}, 'final')" type="button" class="px-5 py-2.5 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 shadow-sm">
                            Bayar Pelunasan ({{ $order->formatted_remaining }})
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-12 rounded-3xl bg-surface-container-lowest border border-secondary-container text-center space-y-3">
                <span class="material-symbols-outlined text-5xl text-outline-variant block">shopping_bag</span>
                <h3 class="font-serif font-bold text-lg text-primary">Belum Ada Pesanan</h3>
                <p class="text-xs text-on-surface-variant max-w-sm mx-auto">Mulai jelajahi katalog vendor pernikahan terverifikasi dan lakukan pemesanan DP aman via Escrow Temu Janji.</p>
                <a href="{{ route('vendor.catalog') }}" class="inline-block mt-2 px-6 py-2.5 rounded-full bg-primary text-on-primary text-xs font-semibold">Jelajah Katalog Vendor</a>
            </div>
        @endforelse
    </div>

    <!-- Midtrans Sandbox Payment Modal -->
    @if($paymentModalOpen && $activeOrder && $activePayment)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 border border-secondary-container shadow-2xl space-y-5 relative">
                <div class="flex items-center justify-between border-b border-secondary-container/60 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Midtrans Snap Sandbox</span>
                        <h3 class="font-serif font-bold text-lg text-primary">{{ $activePayment->type === 'dp' ? 'Pembayaran DP (30%)' : 'Pelunasan Akhir (70%)' }}</h3>
                    </div>
                    <button wire:click="closePaymentModal" class="p-1.5 rounded-full hover:bg-surface-container"><span class="material-symbols-outlined">close</span></button>
                </div>

                @if($paymentStep === 'success')
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs space-y-1 text-center">
                        <span class="material-symbols-outlined text-3xl text-emerald-700">check_circle</span>
                        <p class="font-bold text-sm">Pembayaran Terverifikasi!</p>
                        <p>Status pesanan diperbarui otomatis menjadi <strong>{{ $activeOrder->status_label }}</strong>.</p>
                    </div>
                    <button wire:click="closePaymentModal" class="w-full py-3 rounded-xl bg-primary text-on-primary text-xs font-semibold">Selesai</button>
                @elseif($paymentStep === 'failed')
                    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-xs space-y-1 text-center">
                        <span class="material-symbols-outlined text-3xl text-red-600">error</span>
                        <p class="font-bold text-sm">Transaksi Kedaluwarsa / Gagal</p>
                        <p>Anda dapat mengulangi pembayaran untuk pesanan ini kapan saja sebelum batas waktu berakhir.</p>
                    </div>
                    <button wire:click="initiatePayment({{ $activeOrder->id }}, '{{ $activePayment->type }}')" class="w-full py-3 rounded-xl bg-primary text-on-primary text-xs font-semibold">Ulangi Transaksi Baru</button>
                @else
                    <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container text-xs space-y-2">
                        <div class="flex justify-between"><span>Order:</span><strong class="font-mono">{{ $activeOrder->order_number }}</strong></div>
                        <div class="flex justify-between"><span>Snap Token:</span><span class="font-mono truncate max-w-[160px]">{{ $activePayment->snap_token }}</span></div>
                        <div class="flex justify-between text-sm pt-2 border-t border-secondary-container/50"><span>Total Tagihan:</span><strong class="font-serif text-primary">{{ $activePayment->formatted_amount }}</strong></div>
                    </div>
                    <div class="space-y-2">
                        <button wire:click="simulateWebhookSettlement" type="button" class="w-full py-3 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800">
                            Simulasi Bayar Sukses (Webhook Settlement)
                        </button>
                        <button wire:click="simulateWebhookFailure" type="button" class="w-full py-2.5 rounded-xl border border-red-300 text-red-700 text-xs font-semibold hover:bg-red-50">
                            Simulasi Pembayaran Kedaluwarsa / Gagal
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Cancel Order Modal -->
    @if($cancelModalOpen)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 border border-secondary-container shadow-2xl space-y-4">
                <h3 class="font-serif font-bold text-lg text-primary">Batalkan Pesanan (FR-31)</h3>
                <p class="text-xs text-on-surface-variant">Tanggal vendor yang terkunci akan dibuka kembali. Jika Anda sudah membayar DP, Admin akan memproses pengembalian dana secara manual sesuai kebijakan.</p>
                <textarea wire:model.defer="cancellationReason" rows="3" placeholder="Tuliskan alasan pembatalan pesanan..." class="w-full p-3 rounded-xl bg-surface-container-low border border-secondary-container text-xs outline-none"></textarea>
                @error('cancellationReason') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('cancelModalOpen', false)" type="button" class="px-4 py-2 rounded-xl border border-secondary-container text-xs font-semibold">Kembali</button>
                    <button wire:click="confirmCancelOrder" type="button" class="px-5 py-2 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Konfirmasi Batalkan</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Verified Review Modal -->
    @if($reviewModalOpen)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 border border-secondary-container shadow-2xl space-y-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Ulasan Terverifikasi (FR-36)</span>
                    <h3 class="font-serif font-bold text-lg text-primary">Nilai Layanan {{ $reviewVendorName }}</h3>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-on-surface block">Rating Bintang</label>
                    <select wire:model="reviewRating" class="w-full px-3 py-2 rounded-xl bg-surface-container-low border border-secondary-container text-xs font-semibold">
                        <option value="5">★★★★★ (5 - Luar Biasa)</option>
                        <option value="4">★★★★☆ (4 - Sangat Baik)</option>
                        <option value="3">★★★☆☆ (3 - Cukup)</option>
                        <option value="2">★★☆☆☆ (2 - Kurang)</option>
                        <option value="1">★☆☆☆☆ (1 - Mengecewakan)</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-on-surface block">Ulasan Pengalaman Anda</label>
                    <textarea wire:model.defer="reviewContent" rows="3" placeholder="Bagikan kualitas layanan, ketepatan waktu, dan keramahan tim vendor..." class="w-full p-3 rounded-xl bg-surface-container-low border border-secondary-container text-xs outline-none"></textarea>
                    @error('reviewContent') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('reviewModalOpen', false)" type="button" class="px-4 py-2 rounded-xl border border-secondary-container text-xs font-semibold">Batal</button>
                    <button wire:click="submitReview" type="button" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800">Kirim Ulasan</button>
                </div>
            </div>
        </div>
    @endif
</div>
