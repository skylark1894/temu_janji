<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline-variant/30 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">UC-16 &amp; UC-17 &bull; FR-31, FR-34, FR-35, FR-40</span>
            <h1 class="font-serif text-3xl font-bold text-on-surface">Transaksi, Pencairan Payout &amp; Laporan CSV</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Catat transfer payout vendor setelah pesanan lunas, tangani refund pembatalan manual, dan ekspor laporan CSV.</p>
        </div>
        <button wire:click="exportCsv" type="button" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 shadow-sm flex items-center gap-2 shrink-0">
            <span class="material-symbols-outlined text-base">download</span>
            <span>Ekspor Laporan CSV (FR-40)</span>
        </button>
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex justify-between">
            <span>{{ $successMessage }}</span>
            <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <!-- Tabs & Date Filters -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex gap-2 p-1 rounded-xl bg-surface-container-low border border-outline-variant/30 text-xs">
            <button wire:click="setTab('payouts')" class="px-4 py-2 rounded-lg font-semibold {{ $activeTab === 'payouts' ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">Pencatatan Payout Vendor (FR-35)</button>
            <button wire:click="setTab('transactions')" class="px-4 py-2 rounded-lg font-semibold {{ $activeTab === 'transactions' ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">Semua Transaksi &amp; Refund</button>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <input wire:model.live="dateFrom" type="date" class="px-3 py-1.5 rounded-xl bg-surface-container-lowest border border-outline-variant/40">
            <span>s/d</span>
            <input wire:model.live="dateTo" type="date" class="px-3 py-1.5 rounded-xl bg-surface-container-lowest border border-outline-variant/40">
        </div>
    </div>

    @if($activeTab === 'payouts')
        <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="p-4 uppercase text-on-surface-variant">Vendor &amp; Rekening</th>
                        <th class="p-4 uppercase text-on-surface-variant">Order</th>
                        <th class="p-4 uppercase text-on-surface-variant">Bruto</th>
                        <th class="p-4 uppercase text-on-surface-variant">Komisi</th>
                        <th class="p-4 uppercase text-on-surface-variant">Bersih Vendor</th>
                        <th class="p-4 uppercase text-on-surface-variant">Status</th>
                        <th class="p-4 uppercase text-on-surface-variant text-right">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @foreach($payouts as $p)
                        <tr>
                            <td class="p-4">
                                <span class="font-bold text-on-surface block">{{ $p->vendor?->name }}</span>
                                <span class="text-[11px] text-on-surface-variant">{{ $p->vendor?->bank_name ?? 'Bank' }} {{ $p->vendor?->bank_account_number ?? '-' }}</span>
                            </td>
                            <td class="p-4 font-mono">#{{ $p->orderItem?->order?->order_number }}</td>
                            <td class="p-4">{{ $p->formatted_gross }}</td>
                            <td class="p-4 text-red-700">{{ $p->formatted_commission }} ({{ $p->commission_rate }}%)</td>
                            <td class="p-4 font-serif font-bold text-primary text-sm">{{ $p->formatted_net }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                @if($p->status === 'pending')
                                    <button wire:click="openMarkPaidModal({{ $p->id }})" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 text-white font-semibold hover:bg-emerald-800">
                                        Catat Dibayar
                                    </button>
                                @elseif($p->status === 'paid')
                                    <span class="text-[11px] font-mono text-emerald-800">{{ $p->transfer_reference }} ({{ $p->paid_at?->format('d/m/Y') }})</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="p-4 uppercase text-on-surface-variant">Order</th>
                        <th class="p-4 uppercase text-on-surface-variant">Pasangan</th>
                        <th class="p-4 uppercase text-on-surface-variant">Tgl Acara</th>
                        <th class="p-4 uppercase text-on-surface-variant">Total</th>
                        <th class="p-4 uppercase text-on-surface-variant">Status</th>
                        <th class="p-4 uppercase text-on-surface-variant text-right">Refund / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @foreach($orders as $order)
                        <tr>
                            <td class="p-4 font-mono font-bold">#{{ $order->order_number }}</td>
                            <td class="p-4 font-semibold">{{ $order->couple_name }}</td>
                            <td class="p-4">{{ $order->event_date?->format('d M Y') }}</td>
                            <td class="p-4 font-serif font-bold text-primary">{{ $order->formatted_total }}</td>
                            <td class="p-4 font-semibold">{{ $order->status_label }}</td>
                            <td class="p-4 text-right">
                                @if($order->refund_status === 'pending_manual_refund')
                                    <button wire:click="openRefundModal({{ $order->id }})" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white font-semibold hover:bg-amber-700">
                                        Catat Refund Selesai
                                    </button>
                                @elseif($order->refund_status === 'refunded')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Refund Selesai</span>
                                @else
                                    <span class="text-on-surface-variant">{{ $order->notes ? \Illuminate\Support\Str::limit($order->notes, 35) : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($payingPayoutId)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 space-y-4 border border-outline-variant/30 shadow-2xl text-xs">
                <h3 class="font-serif font-bold text-lg">Catat Pencairan Payout ke Vendor (FR-35)</h3>
                <div>
                    <label class="font-semibold block mb-1">Nomor Referensi Transfer *</label>
                    <input wire:model.defer="transferReference" type="text" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border text-sm">
                    @error('transferReference') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-semibold block mb-1">Catatan Admin</label>
                    <textarea wire:model.defer="payoutNotes" rows="2" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('payingPayoutId', null)" class="px-4 py-2 rounded-xl border text-xs font-semibold">Batal</button>
                    <button wire:click="markPayoutPaid" class="px-5 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold">Simpan &amp; Tandai Dibayar</button>
                </div>
            </div>
        </div>
    @endif

    @if($refundOrderId)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 space-y-4 border border-outline-variant/30 shadow-2xl text-xs">
                <h3 class="font-serif font-bold text-lg">Catat Refund Manual Pembatalan (FR-31)</h3>
                <textarea wire:model.defer="refundNotes" rows="3" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border text-xs"></textarea>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('refundOrderId', null)" class="px-4 py-2 rounded-xl border text-xs font-semibold">Batal</button>
                    <button wire:click="markRefundCompleted" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold">Konfirmasi Refund Selesai</button>
                </div>
            </div>
        </div>
    @endif
</div>
