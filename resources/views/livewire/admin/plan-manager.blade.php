<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-6">
    <div class="border-b border-outline-variant/30 pb-6">
        <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">UC-15 &bull; FR-32 &amp; BR-10</span>
        <h1 class="font-serif text-3xl font-bold text-on-surface">Kelola Paket Langganan Vendor &amp; Tarif Komisi</h1>
        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Atur biaya bulanan/tahunan, persentase komisi transaksi, batas layanan aktif, foto, dan uji coba gratis.</p>
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex justify-between">
            <span>{{ $successMessage }}</span>
            <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $plan)
            <div class="p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-serif font-bold text-xl text-on-surface">{{ $plan->name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $plan->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200' }}">
                            {{ $plan->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p>Bulanan: <strong>Rp {{ number_format($plan->price_monthly, 0, ',', '.') }}</strong> &bull; Tahunan: <strong>Rp {{ number_format($plan->price_yearly, 0, ',', '.') }}</strong></p>
                    <p>Komisi: <strong class="text-primary">{{ $plan->commission_rate }}%</strong> &bull; Prioritas: <strong>{{ $plan->catalog_priority }}</strong></p>
                    <p>Batas Layanan: <strong>{{ $plan->isUnlimitedServices() ? 'Tanpa Batas' : $plan->max_services }}</strong> &bull; Foto: <strong>{{ $plan->max_images_per_service }}</strong> &bull; Staf: <strong>{{ $plan->max_staff }}</strong></p>
                    <p>Trial: <strong>{{ $plan->trial_days }} hari</strong> &bull; Ekspor CSV: <strong>{{ $plan->has_csv_export ? 'Ya' : 'Tidak' }}</strong></p>
                </div>
                <button wire:click="editPlan({{ $plan->id }})" class="w-full py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800">
                    Ubah Konfigurasi {{ $plan->name }}
                </button>
            </div>
        @endforeach
    </div>

    @if($editingPlanId)
        <form wire:submit="savePlan" class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-primary/40 shadow-lg space-y-4 text-xs">
            <h3 class="font-serif font-bold text-xl text-on-surface">Edit Paket: {{ $name }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="font-semibold block mb-1">Nama Paket</label>
                    <input wire:model.defer="name" type="text" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Harga Bulanan (IDR)</label>
                    <input wire:model.defer="priceMonthly" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Harga Tahunan (IDR)</label>
                    <input wire:model.defer="priceYearly" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Komisi (%)</label>
                    <input wire:model.defer="commissionRate" type="number" step="0.5" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Maks Layanan (kosong = ∞)</label>
                    <input wire:model.defer="maxServices" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Maks Foto / Layanan</label>
                    <input wire:model.defer="maxImagesPerService" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Maks Akun Staf</label>
                    <input wire:model.defer="maxStaff" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Trial (Hari)</label>
                    <input wire:model.defer="trialDays" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border text-sm">
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input wire:model="hasCsvExport" type="checkbox" class="rounded text-primary">
                    <span class="font-semibold">Akses Ekspor CSV Pendapatan</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input wire:model="isActive" type="checkbox" class="rounded text-primary">
                    <span class="font-semibold">Paket Aktif</span>
                </label>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button wire:click="$set('editingPlanId', null)" type="button" class="px-4 py-2 rounded-xl border text-xs font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold">Simpan Paket</button>
            </div>
        </form>
    @endif
</div>
