<div class="w-full flex flex-col">
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/4 w-[800px] h-[500px] bg-primary-container/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Editorial Intro & Summary -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[16px] text-primary fill-1">account_balance_wallet</span>
                        <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Pendapatan, Komisi &amp; Payout (FR-34, FR-35)</span>
                    </div>
                    <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-[1.1]">
                        Sistem Pembayaran Terproteksi, Bebas Drama Pelunasan Klien
                    </h1>
                    <p class="font-body-lg text-base text-on-surface-variant max-w-2xl leading-relaxed">
                        Komisi platform dikunci berdasarkan paket langganan Anda saat pesanan dibuat, dihitung otomatis pada saat pesanan Lunas, dan pencairan dicatat oleh Admin ke rekening studio Anda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <button wire:click="openBankModal" type="button" class="px-5 py-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface font-semibold text-xs flex items-center gap-2 hover:bg-surface-container">
                        <span class="material-symbols-outlined text-base text-primary">account_balance</span>
                        <span>Rekening Tujuan Payout</span>
                    </button>
                    <button wire:click="exportCsv" type="button" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-semibold text-xs flex items-center gap-2 hover:bg-neutral-800 shadow-sm">
                        <span class="material-symbols-outlined text-base">download</span>
                        <span>Ekspor CSV {{ ($activePlan && $activePlan->has_csv_export) ? '' : '(Premium)' }}</span>
                    </button>
                </div>
            </div>

            <!-- 4 Real Financial Bento Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-8">
                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
                    <span class="text-xs uppercase tracking-wider text-secondary font-semibold block mb-2">Dalam Proses DP Escrow</span>
                    <h3 class="text-2xl font-serif font-bold text-primary">Rp {{ number_format($dpEscrowLocked, 0, ',', '.') }}</h3>
                    <p class="text-[11px] text-on-surface-variant mt-1">Payout dihitung saat pelanggan lunas (FR-34)</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-amber-300 shadow-sm">
                    <span class="text-xs uppercase tracking-wider text-amber-800 font-bold block mb-2">Menunggu Pencairan Admin</span>
                    <h3 class="text-2xl font-serif font-bold text-amber-900">Rp {{ number_format($payoutPending, 0, ',', '.') }}</h3>
                    <p class="text-[11px] text-amber-800 mt-1">Payout bersih siap dicatat bayar oleh Admin</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-emerald-300 shadow-sm">
                    <span class="text-xs uppercase tracking-wider text-emerald-800 font-bold block mb-2">Pendapatan Bersih Dibayar</span>
                    <h3 class="text-2xl font-serif font-bold text-emerald-800">Rp {{ number_format($payoutPaid, 0, ',', '.') }}</h3>
                    <p class="text-[11px] text-emerald-700 mt-1">Telah ditransfer ke {{ $vendor?->bank_name ?? 'Rekening Mitra' }}</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
                    <span class="text-xs uppercase tracking-wider text-secondary font-semibold block mb-2">Total Komisi Platform</span>
                    <h3 class="text-2xl font-serif font-bold text-on-surface">Rp {{ number_format($totalCommission, 0, ',', '.') }}</h3>
                    <p class="text-[11px] text-on-surface-variant mt-1">Tarif paket aktif saat ini: <strong>{{ $vendor?->effectiveCommissionRate() }}%</strong></p>
                </div>
            </div>
        </section>

        @if($successMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 flex items-center justify-between text-sm">
                    <span class="font-medium">{{ $successMessage }}</span>
                    <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
                </div>
            </div>
        @endif

        @if($errorMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex items-center justify-between text-sm">
                    <span class="font-medium">{{ $errorMessage }}</span>
                    <a href="{{ route('mitra.langganan') }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Upgrade Premium</a>
                </div>
            </div>
        @endif

        <!-- Payout Ledger Table -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
            <div class="p-6 sm:p-8 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-md space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-outline-variant/30">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-primary font-semibold block">Buku Besar Komisi &amp; Payout</span>
                        <h2 class="text-xl font-serif font-bold text-on-surface">Riwayat Payout &amp; Perhitungan Komisi Terkunci</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <input wire:model.live.debounce.300ms="searchInvoice" type="text" placeholder="Cari Order # / Pengantin..." class="px-3.5 py-2 rounded-xl bg-surface-container-low border border-outline-variant/30 text-xs w-52">
                        <div class="flex items-center gap-1 p-1 rounded-xl bg-surface-container-low border border-outline-variant/30 text-xs">
                            @foreach(['all' => 'Semua', 'pending' => 'Menunggu Admin', 'paid' => 'Dibayar', 'cancelled' => 'Dibatalkan'] as $fKey => $fLabel)
                                <button wire:click="setFilter('{{ $fKey }}')" class="px-3 py-1 rounded-lg font-semibold {{ $activeFilter === $fKey ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant' }}">
                                    {{ $fLabel }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="bg-surface-container-low border-b border-outline-variant/30">
                            <tr>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Pesanan</th>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Nilai Bruto</th>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Komisi Terkunci</th>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Bersih Vendor</th>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Status</th>
                                <th class="p-3.5 font-semibold uppercase text-on-surface-variant">Referensi / Tgl Transfer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/20">
                            @forelse($payouts as $p)
                                <tr class="hover:bg-surface-container-low/60">
                                    <td class="p-3.5">
                                        <span class="font-mono font-bold text-on-surface block">#{{ $p->orderItem?->order?->order_number ?? 'ORD-'.$p->id }}</span>
                                        <span class="text-[11px] text-on-surface-variant">{{ $p->orderItem?->order?->couple_name }} &bull; {{ $p->orderItem?->package?->name }}</span>
                                    </td>
                                    <td class="p-3.5 font-semibold">{{ $p->formatted_gross }}</td>
                                    <td class="p-3.5 text-red-700 font-medium">- {{ $p->formatted_commission }} ({{ $p->commission_rate }}%)</td>
                                    <td class="p-3.5 font-serif font-bold text-primary text-sm">{{ $p->formatted_net }}</td>
                                    <td class="p-3.5">
                                        @if($p->status === 'paid')
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Dibayar</span>
                                        @elseif($p->status === 'cancelled')
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700">Dibatalkan</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Menunggu Admin</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-on-surface-variant">
                                        @if($p->paid_at)
                                            <span class="font-mono block text-on-surface">{{ $p->transfer_reference ?? 'Transfer Tercatat' }}</span>
                                            <span class="text-[11px]">{{ $p->paid_at->format('d M Y H:i') }}</span>
                                        @else
                                            <span>{{ $p->notes ?? 'Menunggu pencatatan payout Admin' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-on-surface-variant">Belum ada catatan payout. Payout otomatis dihitung ketika pesanan lunas (FR-34).</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Bank Account Modal -->
    @if($showBankModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-4 border border-outline-variant/30 shadow-2xl">
                <div class="flex items-center justify-between border-b border-outline-variant/30 pb-3">
                    <h3 class="font-serif font-bold text-lg text-on-surface">Rekening Tujuan Pencairan Admin</h3>
                    <button wire:click="closeBankModal"><span class="material-symbols-outlined">close</span></button>
                </div>
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="font-semibold block mb-1">Bank</label>
                        <select wire:model.defer="bankName" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                            <option value="BCA">BCA</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BNI">BNI</option>
                            <option value="BRI">BRI</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-semibold block mb-1">Nomor Rekening</label>
                        <input wire:model.defer="accountNumber" type="text" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                    </div>
                    <div>
                        <label class="font-semibold block mb-1">Atas Nama</label>
                        <input wire:model.defer="accountHolder" type="text" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button wire:click="closeBankModal" class="px-4 py-2 rounded-xl border border-outline-variant/40 text-xs font-semibold">Batal</button>
                    <button wire:click="saveBankDetails" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold">Simpan Rekening</button>
                </div>
            </div>
        </div>
    @endif
</div>
