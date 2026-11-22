<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-8">
    <div class="border-b border-outline-variant/30 pb-6">
        <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">Monitoring Platform SaaS (FR-39 &amp; BM Sec 11)</span>
        <h1 class="font-serif text-3xl font-bold text-on-surface">Dashboard Admin &amp; Indikator Kinerja Bisnis</h1>
        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Pantau GMV transaksi, take rate efektif, pendapatan langganan, antrean verifikasi vendor, serta pencairan payout.</p>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-secondary block mb-1">GMV (Nilai Transaksi Bruto)</span>
            <p class="text-2xl sm:text-3xl font-serif font-bold text-on-surface">Rp {{ number_format($gmv, 0, ',', '.') }}</p>
            <span class="text-[11px] text-on-surface-variant mt-1 block">Take Rate Efektif: <strong class="text-primary">{{ $effectiveTakeRate }}%</strong></span>
        </div>

        <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-secondary block mb-1">Total Komisi &amp; Langganan</span>
            <p class="text-2xl sm:text-3xl font-serif font-bold text-emerald-800">Rp {{ number_format($platformRevenue, 0, ',', '.') }}</p>
            <span class="text-[11px] text-on-surface-variant mt-1 block">Komisi: Rp {{ number_format($totalCommission, 0, ',', '.') }} &bull; Langganan: Rp {{ number_format($subscriptionRevenue, 0, ',', '.') }}</span>
        </div>

        <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-secondary block mb-1">Vendor Aktif &amp; Konversi Berbayar</span>
            <p class="text-2xl sm:text-3xl font-serif font-bold text-primary">{{ $activeVendorsCount }} Aktif <span class="text-base font-normal text-amber-700">({{ $pendingVendorsCount }} Pending)</span></p>
            <span class="text-[11px] text-on-surface-variant mt-1 block">Konversi Free &rarr; Pro/Premium: <strong>{{ $paidConversionRate }}%</strong></span>
        </div>
    </div>

    <!-- Quick Action Queues -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Vendor Queue -->
        <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-outline-variant/20 pb-3">
                <h2 class="font-serif font-bold text-lg text-on-surface">Antrean Verifikasi Vendor (FR-06)</h2>
                <a href="{{ route('admin.vendors') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-outline-variant/20 text-xs">
                @forelse($pendingVendors as $pv)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-on-surface">{{ $pv->name }}</p>
                            <span class="text-[11px] text-on-surface-variant">{{ $pv->city }} &bull; {{ $pv->document_notes }}</span>
                        </div>
                        <a href="{{ route('admin.vendors') }}" class="px-3 py-1 rounded-lg bg-amber-100 text-amber-900 font-semibold">Tinjau</a>
                    </div>
                @empty
                    <p class="py-4 text-center text-on-surface-variant">Semua vendor telah diverifikasi.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Payout & Refund Queue -->
        <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-outline-variant/20 pb-3">
                <h2 class="font-serif font-bold text-lg text-on-surface">Payout Pending &amp; Refund Manual</h2>
                <a href="{{ route('admin.transactions') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Transaksi &rarr;</a>
            </div>
            <div class="divide-y divide-outline-variant/20 text-xs">
                @foreach($pendingPayouts as $pp)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-on-surface">Payout: {{ $pp->vendor?->name }}</p>
                            <span class="text-[11px] text-on-surface-variant">Order #{{ $pp->orderItem?->order?->order_number }} &bull; Komisi {{ $pp->commission_rate }}%</span>
                        </div>
                        <span class="font-serif font-bold text-primary">{{ $pp->formatted_net }}</span>
                    </div>
                @endforeach
                @foreach($pendingRefundOrders as $ro)
                    <div class="py-3 flex items-center justify-between text-red-800">
                        <div>
                            <p class="font-bold">Refund Manual: #{{ $ro->order_number }}</p>
                            <span class="text-[11px]">{{ $ro->couple_name }} &bull; Dibatalkan</span>
                        </div>
                        <a href="{{ route('admin.transactions') }}" class="px-3 py-1 rounded-lg bg-red-100 text-red-800 font-semibold">Proses</a>
                    </div>
                @endforeach
                @if($pendingPayouts->isEmpty() && $pendingRefundOrders->isEmpty())
                    <p class="py-4 text-center text-on-surface-variant">Tidak ada payout atau refund tertunda.</p>
                @endif
            </div>
        </div>
    </div>
</div>
