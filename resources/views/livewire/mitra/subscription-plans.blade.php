<div class="w-full flex flex-col">
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-secondary-container/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Intro & Billing Cycle Switch -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-10">
            <div class="flex flex-col items-center text-center max-w-3xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-[16px] text-primary fill-1">loyalty</span>
                    <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Model Bisnis SaaS Mitra (FR-12, FR-33)</span>
                </div>
                <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-tight">
                    Pilihan Paket Kemitraan yang Menyesuaikan Skala Usaha Anda
                </h1>
                <p class="font-body-lg text-base text-on-surface-variant leading-relaxed">
                    Mulai gratis tanpa biaya tetap, atau upgrade ke <strong>Pro</strong> / <strong>Premium</strong> untuk memangkas komisi transaksi hingga 5% dan meraih prioritas tampil di katalog.
                </p>

                @if($activeSub)
                    <div class="px-4 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-xs text-on-surface">
                        Status Langganan Saat Ini: <strong class="text-primary">{{ $activeSub->plan?->name }}</strong>
                        ({{ strtoupper($activeSub->status) }})
                        @if($activeSub->end_date)
                            &bull; Berlaku s/d <strong>{{ $activeSub->end_date->format('d M Y') }}</strong>
                        @endif
                        @if($activeSub->pendingPlan)
                            <span class="block text-amber-800 font-semibold mt-0.5">Dijadwalkan pindah ke {{ $activeSub->pendingPlan->name }} pada akhir periode.</span>
                        @endif
                    </div>
                @endif

                <div class="pt-2 flex items-center justify-center">
                    <div class="p-1 rounded-2xl bg-surface-container-high border border-outline-variant/30 flex items-center gap-1 shadow-sm">
                        <button wire:click="toggleBilling('monthly')" type="button" class="px-5 py-2 rounded-xl text-xs font-semibold transition-all {{ $billingCycle === 'monthly' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant' }}">
                            Penagihan Bulanan
                        </button>
                        <button wire:click="toggleBilling('yearly')" type="button" class="px-5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ $billingCycle === 'yearly' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant' }}">
                            <span>Tahunan</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-600/15 text-emerald-800 text-[10px] font-bold">Bayar 10 Bulan</span>
                        </button>
                    </div>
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
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-center justify-between text-sm">
                    <span class="font-medium">{{ $errorMessage }}</span>
                    <button wire:click="$set('errorMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
                </div>
            </div>
        @endif

        <!-- Dynamic Plans Grid from SubscriptionPlan Table -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
                @foreach($plans as $plan)
                    @php
                        $isCurrent = $activePlanSlug === $plan->slug;
                        $currentPriority = $plans->firstWhere('slug', $activePlanSlug)?->catalog_priority ?? 1;
                        $isPro = $plan->slug === 'pro';
                        $displayPrice = $billingCycle === 'yearly' ? $plan->price_yearly : $plan->price_monthly;
                    @endphp
                    <div class="p-8 rounded-3xl bg-surface-container-lowest border {{ $isCurrent ? 'border-primary ring-2 ring-primary/20' : ($isPro ? 'border-2 border-primary shadow-xl' : 'border-outline-variant/30 shadow-md') }} flex flex-col justify-between space-y-6 relative overflow-hidden">
                        @if($isPro)
                            <div class="absolute top-0 right-0 bg-primary text-on-primary px-4 py-1 rounded-bl-2xl text-[10px] font-bold uppercase tracking-wider">Paling Populer</div>
                        @endif

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs uppercase tracking-wider font-bold {{ $isPro ? 'text-primary' : 'text-secondary' }}">Paket {{ $plan->name }}</span>
                                @if($isCurrent)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-emerald-600/15 text-emerald-800 font-bold">Paket Aktif</span>
                                @endif
                            </div>

                            <div>
                                <span class="text-3xl font-serif font-bold text-on-surface">Rp {{ number_format($displayPrice, 0, ',', '.') }}</span>
                                <span class="text-xs text-on-surface-variant">/{{ $billingCycle === 'yearly' ? 'tahun' : 'bulan' }}</span>
                            </div>

                            <div class="p-3 rounded-xl bg-surface-container-low text-xs space-y-1">
                                <div class="flex justify-between"><span>Komisi Transaksi:</span><strong class="text-emerald-800">{{ $plan->commission_rate }}%</strong></div>
                                <div class="flex justify-between"><span>Layanan Aktif:</span><strong>{{ $plan->isUnlimitedServices() ? 'Tanpa Batas' : $plan->max_services . ' Layanan' }}</strong></div>
                                <div class="flex justify-between"><span>Foto / Layanan:</span><strong>{{ $plan->max_images_per_service }} Foto</strong></div>
                                <div class="flex justify-between"><span>Akun Staf &amp; Dukungan:</span><strong>{{ $plan->max_staff }} Staf &bull; {{ $plan->support_level }}</strong></div>
                            </div>

                            <ul class="space-y-2 text-xs text-on-surface-variant">
                                @foreach($plan->features ?? [] as $feat)
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-primary text-base">check</span>
                                        <span>{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="space-y-2">
                            @if($plan->trial_days > 0 && $vendor && !$vendor->has_used_trial && !$isCurrent)
                                <button wire:click="startTrial('{{ $plan->slug }}')" type="button" class="w-full py-2.5 rounded-xl bg-secondary-container text-on-secondary-container font-bold text-xs hover:bg-secondary-fixed">
                                    Coba Gratis {{ $plan->trial_days }} Hari
                                </button>
                            @endif

                            @if($isCurrent)
                                <button type="button" disabled class="w-full py-3 rounded-xl bg-surface-container text-on-surface font-bold text-xs cursor-default">
                                    Paket Aktif Saat Ini
                                </button>
                            @elseif($plan->catalog_priority > $currentPriority)
                                <button wire:click="choosePlan('{{ $plan->slug }}')" type="button" class="w-full py-3 rounded-xl bg-primary text-on-primary font-bold text-xs hover:bg-neutral-800 shadow-sm">
                                    Upgrade ke {{ $plan->name }} (Midtrans)
                                </button>
                            @else
                                <button wire:click="choosePlan('{{ $plan->slug }}')" type="button" class="w-full py-3 rounded-xl border border-primary/50 text-primary font-semibold text-xs hover:bg-surface-container">
                                    Jadwalkan Pindah ke {{ $plan->name }}
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Interactive Break-Even Simulator (Business Model Sec 5) -->
        <section class="max-w-5xl mx-auto px-6 lg:px-12 pb-16">
            <div class="p-8 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant/20 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary block">Kalkulator Titik Impas (Model Bisnis)</span>
                        <h2 class="text-xl font-serif font-bold text-on-surface">Simulasi Biaya Total Bulanan Vendor</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-on-surface-variant block">Penjualan Bulanan Anda:</span>
                        <span class="text-xl font-serif font-bold text-primary">Rp {{ number_format($simulatedMonthlySales, 0, ',', '.') }}</span>
                    </div>
                </div>

                <input type="range" wire:model.live="simulatedMonthlySales" min="1000000" max="50000000" step="1000000" class="w-full accent-primary cursor-pointer">

                @php
                    $costFree = (int) round($simulatedMonthlySales * 0.10);
                    $costPro = 99000 + (int) round($simulatedMonthlySales * 0.07);
                    $costPremium = 249000 + (int) round($simulatedMonthlySales * 0.05);
                    $cheapest = min($costFree, $costPro, $costPremium);
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-2xl border {{ $costFree === $cheapest ? 'border-emerald-500 bg-emerald-50' : 'border-outline-variant/30 bg-surface-container-low' }}">
                        <span class="font-bold block">Paket Free (Rp 0 + 10%)</span>
                        <span class="text-lg font-serif font-bold text-on-surface">Rp {{ number_format($costFree, 0, ',', '.') }}</span>
                        @if($costFree === $cheapest) <span class="block text-[11px] font-bold text-emerald-700 mt-1">Paling Hemat</span> @endif
                    </div>
                    <div class="p-4 rounded-2xl border {{ $costPro === $cheapest ? 'border-emerald-500 bg-emerald-50' : 'border-outline-variant/30 bg-surface-container-low' }}">
                        <span class="font-bold block">Paket Pro (Rp 99rb + 7%)</span>
                        <span class="text-lg font-serif font-bold text-on-surface">Rp {{ number_format($costPro, 0, ',', '.') }}</span>
                        @if($costPro === $cheapest) <span class="block text-[11px] font-bold text-emerald-700 mt-1">Paling Hemat (&ge; Rp 3,3jt)</span> @endif
                    </div>
                    <div class="p-4 rounded-2xl border {{ $costPremium === $cheapest ? 'border-emerald-500 bg-emerald-50' : 'border-outline-variant/30 bg-surface-container-low' }}">
                        <span class="font-bold block">Paket Premium (Rp 249rb + 5%)</span>
                        <span class="text-lg font-serif font-bold text-on-surface">Rp {{ number_format($costPremium, 0, ',', '.') }}</span>
                        @if($costPremium === $cheapest) <span class="block text-[11px] font-bold text-emerald-700 mt-1">Paling Hemat (&ge; Rp 7,5jt)</span> @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion -->
        <section class="max-w-4xl mx-auto px-6 lg:px-12 pb-20">
            <div class="p-8 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                <h2 class="font-serif font-bold text-2xl text-center text-on-surface">Pertanyaan Seputar Kemitraan Temu Janji</h2>
                <div class="divide-y divide-outline-variant/20 text-xs">
                    <div class="py-3">
                        <button wire:click="toggleFaq(1)" class="w-full flex justify-between font-bold text-sm text-left">
                            <span>Bagaimana perhitungan komisi jika saya upgrade di tengah pesanan berjalan?</span>
                            <span class="material-symbols-outlined text-base">expand_more</span>
                        </button>
                        @if($activeFaq === 1)
                            <p class="mt-2 text-on-surface-variant">Tarif komisi dikunci pada saat pesanan dibuat (BM Sec 4.1). Pesanan baru setelah Anda upgrade langsung menikmati tarif lebih rendah!</p>
                        @endif
                    </div>
                    <div class="py-3">
                        <button wire:click="toggleFaq(2)" class="w-full flex justify-between font-bold text-sm text-left">
                            <span>Apa yang terjadi jika layanan aktif melebihi batas saat downgrade ke Free?</span>
                            <span class="material-symbols-outlined text-base">expand_more</span>
                        </button>
                        @if($activeFaq === 2)
                            <p class="mt-2 text-on-surface-variant">Layanan di atas batas (maks 5 untuk Free) hanya dinonaktifkan sementara dan tidak dihapus sampai Anda memilih layanan aktif atau upgrade ulang (BM Sec 8).</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Midtrans Subscription Payment Modal (FR-33) -->
    @if($paymentModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-4 border border-outline-variant/30 shadow-2xl text-center">
                <span class="text-xs font-bold uppercase tracking-wider text-primary">Midtrans Snap Sandbox</span>
                <h3 class="font-serif font-bold text-xl text-on-surface">Pembayaran Paket {{ $pendingPlanName }}</h3>
                <p class="text-xs text-on-surface-variant">Total Tagihan (setelah kredit prorata jika ada):</p>
                <p class="text-2xl font-serif font-bold text-primary">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</p>
                <div class="space-y-2 pt-3">
                    <button wire:click="simulateSubscriptionPayment" type="button" class="w-full py-3 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800">
                        Simulasi Pembayaran Sukses &amp; Aktifkan Sekarang
                    </button>
                    <button wire:click="closePaymentModal" type="button" class="w-full py-2.5 rounded-xl border border-outline-variant/40 text-xs font-semibold">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
