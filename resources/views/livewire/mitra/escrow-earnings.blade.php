<div class="w-full flex flex-col">
    <!-- Subtle Ambient Glow -->
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/4 w-[800px] h-[500px] bg-primary-container/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Editorial Intro Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[16px] text-primary fill-1">account_balance_wallet</span>
                        <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Proteksi Finansial Vendor</span>
                    </div>
                    <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-[1.1]">
                        Sistem Pembayaran Terproteksi, Bebas Drama Pelunasan Klien
                    </h1>
                    <p class="font-body-lg text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                        Mekanisme Escrow (rekening bersama) resmi berlisensi memastikan uang muka calon pengantin terkunci aman sebelum hari pelaksanaan, dan pelunasan dicairkan instan tanpa penundaan.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <button wire:click="openPayoutModal" type="button" 
                            class="px-6 py-3 rounded-2xl bg-primary text-on-primary font-semibold text-xs flex items-center gap-2 hover:bg-neutral-800 transition-all shadow-md">
                        <span class="material-symbols-outlined text-base">bolt</span>
                        <span>Tarik Dana Cepat</span>
                    </button>
                </div>
            </div>

            <!-- 3 Financial Summary Bento Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-8">
                <!-- Card 1: Escrow Locked -->
                <div class="p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Total Escrow Terkunci</span>
                        <div class="w-10 h-10 rounded-full bg-emerald-600/10 flex items-center justify-center text-emerald-700">
                            <span class="material-symbols-outlined text-xl">lock</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-display-lg text-2xl sm:text-3xl font-serif font-bold text-emerald-800">
                            Rp {{ number_format($escrowLocked, 0, ',', '.') }}
                        </h3>
                        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-emerald-600 fill-1">verified</span>
                            <span>Tersimpan aman untuk acara mendatang</span>
                        </p>
                    </div>
                </div>

                <!-- Card 2: Ready to Withdraw -->
                <div class="p-6 rounded-3xl bg-surface-container-lowest border border-primary/30 shadow-md flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-label-sm text-xs uppercase tracking-wider text-primary font-bold">Dana Siap Dicairkan</span>
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-xl">payments</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-display-lg text-2xl sm:text-3xl font-serif font-bold text-on-surface">
                            Rp {{ number_format($readyToWithdraw, 0, ',', '.') }}
                        </h3>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs text-on-surface-variant">Layanan selesai divalidasi</span>
                            <button wire:click="openPayoutModal" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                                <span>Cairkan Sekarang</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Total Historical Revenue -->
                <div class="p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Total Pendapatan Bersih</span>
                        <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-xl">trending_up</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-display-lg text-2xl sm:text-3xl font-serif font-bold text-on-surface">
                            Rp {{ number_format($totalOrdersRevenue, 0, ',', '.') }}
                        </h3>
                        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-primary">percent</span>
                            <span>Komisi Mitra 7% (Potongan Otomatis)</span>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feedback Alert -->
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

        <!-- 3-Step Escrow Mechanism Diagram Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-12">
            <div class="p-8 sm:p-10 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-6">
                <div>
                    <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold block">Transparansi Finansial</span>
                    <h2 class="font-headline-sm text-2xl font-serif font-bold text-on-surface">Mekanisme Escrow 3 Langkah: Dari Janji Temu Hingga Rekening</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/20 space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="font-serif font-bold text-xl text-primary">01</span>
                            <span class="material-symbols-outlined text-primary text-xl">lock</span>
                        </div>
                        <h3 class="font-bold text-sm text-on-surface">Calon Pengantin Bayar DP • Tanggal Terkunci</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Dana DP masuk ke rekening bersama resmi Temu Janji. Vendor menerima konfirmasi instan tanpa risiko cek kosong atau PHP.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/20 space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="font-serif font-bold text-xl text-primary">02</span>
                            <span class="material-symbols-outlined text-primary text-xl">diversity_1</span>
                        </div>
                        <h3 class="font-bold text-sm text-on-surface">Vendor Eksekusi Layanan Dengan Ketenangan</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Studio mempersiapkan kru, busana, dan fitting dengan kepastian pembayaran yang telah terjamin oleh sistem kontrak digital.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/20 space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="font-serif font-bold text-xl text-primary">03</span>
                            <span class="material-symbols-outlined text-primary text-xl">payments</span>
                        </div>
                        <h3 class="font-bold text-sm text-on-surface">Validasi &amp; Pencairan Otomatis Dalam Hitungan Jam</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Setelah acara selesai dan divalidasi, dana otomatis masuk ke saldo siap cair dan dapat ditransfer langsung ke rekening bank vendor.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Transaction Ledger & Payout History -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
            <div class="p-6 sm:p-8 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-md space-y-6">
                
                <!-- Table Controls Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-outline-variant/30">
                    <div>
                        <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold block">Buku Besar Transaksi</span>
                        <h2 class="font-headline-sm text-xl font-serif font-bold text-on-surface">Riwayat Transaksi &amp; Faktur Pajak Otomatis</h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Search Box -->
                        <div class="relative">
                            <input wire:model.live.debounce.300ms="searchInvoice" type="text" placeholder="Cari invoice / pengantin..." 
                                   class="pl-9 pr-4 py-2 rounded-xl bg-surface-container-low border border-outline-variant/30 text-xs text-on-surface outline-none focus:border-primary w-48 sm:w-60">
                            <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-2.5 top-2.5">search</span>
                        </div>

                        <!-- Filter Tabs -->
                        <div class="flex items-center gap-1.5 p-1 rounded-xl bg-surface-container-low border border-outline-variant/30 text-xs">
                            <button wire:click="setFilter('all')" class="px-3 py-1.5 rounded-lg font-semibold {{ $activeFilter === 'all' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">Semua</button>
                            <button wire:click="setFilter('cair')" class="px-3 py-1.5 rounded-lg font-semibold {{ $activeFilter === 'cair' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">Selesai &amp; Cair</button>
                            <button wire:click="setFilter('escrow')" class="px-3 py-1.5 rounded-lg font-semibold {{ $activeFilter === 'escrow' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">Escrow Aktif</button>
                        </div>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="bg-surface-container-low border-b border-outline-variant/30">
                            <tr>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">Nomor Invoice</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">Calon Pengantin</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">Tanggal Acara</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">Total Nilai</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">DP Escrow</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant">Status Finansial</th>
                                <th class="p-3.5 font-semibold uppercase tracking-wider text-on-surface-variant text-right">Faktur &amp; Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/20">
                            @forelse($transactions as $order)
                                <tr class="hover:bg-surface-container-low/60 transition-colors">
                                    <td class="p-3.5 font-mono font-bold text-on-surface">
                                        #INV-{{ substr(strtoupper($order->order_number ?? $order->id), 0, 8) }}
                                    </td>
                                    <td class="p-3.5">
                                        <div class="font-semibold text-on-surface">{{ $order->couple_name }}</div>
                                        <span class="text-[11px] text-on-surface-variant">{{ $order->venue_name ?? 'Ballroom' }}</span>
                                    </td>
                                    <td class="p-3.5 text-on-surface-variant">
                                        {{ \Carbon\Carbon::parse($order->wedding_date)->format('d M Y') }}
                                    </td>
                                    <td class="p-3.5 font-semibold text-on-surface">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 text-emerald-800 font-semibold">
                                        Rp {{ number_format($order->down_payment ?? ($order->total_price * 0.3), 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5">
                                        @if($order->status === 'completed')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-600/10 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Selesai &amp; Cair
                                            </span>
                                        @elseif(in_array($order->status, ['confirmed', 'down_payment_paid']))
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                                Escrow Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-surface-container text-on-surface-variant">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-right">
                                        <button type="button" class="px-3 py-1 rounded-lg border border-outline-variant/40 bg-surface-container-low hover:bg-surface-container text-[11px] font-semibold text-on-surface inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-xs">download</span>
                                            <span>PDF</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-on-surface-variant">Tidak ada transaksi ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Recent Payout Requests Section -->
                @if($payouts->count() > 0)
                    <div class="pt-6 border-t border-outline-variant/30 space-y-4">
                        <h4 class="font-serif font-bold text-base text-on-surface">Riwayat Penarikan Dana ke Rekening Bank</h4>
                        <div class="divide-y divide-outline-variant/20">
                            @foreach($payouts as $p)
                                <div class="py-3 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-primary font-bold">
                                            <span class="material-symbols-outlined text-sm">account_balance</span>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-on-surface">{{ $p->notes ?? 'Penarikan Dana Mitra' }}</p>
                                            <span class="text-[11px] text-on-surface-variant">{{ $p->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-serif font-bold text-primary text-sm">Rp {{ number_format($p->net_amount, 0, ',', '.') }}</p>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->status === 'paid' ? 'bg-emerald-600/10 text-emerald-800' : 'bg-amber-500/10 text-amber-800' }}">
                                            {{ strtoupper($p->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </section>
    </div>

    <!-- Payout Request Modal -->
    @if($showPayoutModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-5 border border-outline-variant/30 shadow-2xl relative">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/30">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-primary">Penarikan Dana Instan</span>
                        <h3 class="font-headline-sm text-xl font-serif font-bold text-on-surface">Cairkan Saldo Mitra</h3>
                    </div>
                    <button wire:click="closePayoutModal" class="p-2 text-on-surface-variant hover:text-on-surface rounded-full">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="p-4 rounded-xl bg-secondary-container/30 border border-secondary-container space-y-1">
                        <span class="text-on-surface-variant">Saldo Siap Dicairkan:</span>
                        <p class="font-serif font-bold text-2xl text-on-surface">Rp {{ number_format($readyToWithdraw, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-emerald-800 font-medium">Bebas biaya admin penarikan untuk Mitra Pro.</p>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Nominal Penarikan (IDR)</label>
                        <input wire:model.live="withdrawAmount" type="number" step="500000" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm font-bold text-on-surface outline-none focus:border-primary">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Bank Tujuan</label>
                        <select wire:model.live="bankName" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                            <option value="BCA">Bank Central Asia (BCA)</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BNI">Bank Negara Indonesia (BNI)</option>
                            <option value="BRI">Bank Rakyat Indonesia (BRI)</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Nomor Rekening</label>
                        <input wire:model.live="accountNumber" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Nama Pemilik Rekening</label>
                        <input wire:model.live="accountHolder" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-outline-variant/30">
                    <button wire:click="closePayoutModal" class="px-5 py-2.5 rounded-xl border border-outline-variant/40 text-xs font-semibold text-on-surface hover:bg-surface-container">
                        Batal
                    </button>
                    <button wire:click="requestPayout" class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors shadow-sm flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">bolt</span>
                        <span>Konfirmasi &amp; Cairkan</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

