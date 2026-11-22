<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant/30 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">UC-04 &bull; FR-05 &amp; FR-06</span>
            <h1 class="font-serif text-3xl font-bold text-on-surface">Verifikasi &amp; Manajemen Vendor</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Hanya vendor berstatus <strong>Active</strong> yang tampil di katalog publik.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari vendor / kota..." class="px-3.5 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-xs">
            <select wire:model.live="statusFilter" class="px-3.5 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-xs font-semibold">
                <option value="all">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="active">Active</option>
                <option value="suspended">Suspended</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex justify-between">
            <span>{{ $successMessage }}</span>
            <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="p-4 uppercase text-on-surface-variant">Vendor &amp; Pemilik</th>
                    <th class="p-4 uppercase text-on-surface-variant">Kategori &amp; Kota</th>
                    <th class="p-4 uppercase text-on-surface-variant">Dokumen Pendukung</th>
                    <th class="p-4 uppercase text-on-surface-variant">Paket</th>
                    <th class="p-4 uppercase text-on-surface-variant">Status</th>
                    <th class="p-4 uppercase text-on-surface-variant text-right">Aksi Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @foreach($vendors as $v)
                    <tr>
                        <td class="p-4">
                            <span class="font-bold text-on-surface block text-sm">{{ $v->name }}</span>
                            <span class="text-[11px] text-on-surface-variant">{{ $v->user?->name }} ({{ $v->user?->email }})</span>
                        </td>
                        <td class="p-4">
                            <span class="block font-medium">{{ $v->categoryRef?->name ?? $v->category }}</span>
                            <span class="text-[11px] text-on-surface-variant">{{ $v->city }}</span>
                        </td>
                        <td class="p-4 max-w-xs text-[11px] text-on-surface-variant">
                            {{ $v->document_notes ?: 'Tidak ada catatan dokumen.' }}
                        </td>
                        <td class="p-4 font-semibold">
                            {{ $v->effectivePlan()?->name ?? 'Free' }} ({{ $v->effectiveCommissionRate() }}%)
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $v->status === 'active' ? 'bg-emerald-100 text-emerald-800' : ($v->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                {{ $v->status }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1.5">
                            @if($v->status !== 'active')
                                <button wire:click="approveVendor({{ $v->id }})" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white font-semibold hover:bg-emerald-800">
                                    Setujui
                                </button>
                            @endif
                            @if($v->status === 'pending')
                                <button wire:click="openRejectModal({{ $v->id }})" class="px-3 py-1.5 rounded-lg border border-red-300 text-red-700 font-semibold hover:bg-red-50">
                                    Tolak
                                </button>
                            @elseif($v->status === 'active')
                                <button wire:click="suspendVendor({{ $v->id }})" class="px-3 py-1.5 rounded-lg border border-red-300 text-red-700 font-semibold hover:bg-red-50">
                                    Tangguhkan
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($rejectVendorId)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-md w-full p-6 space-y-4 border border-outline-variant/30 shadow-2xl">
                <h3 class="font-serif font-bold text-lg">Tolak Verifikasi Vendor</h3>
                <textarea wire:model.defer="rejectionReason" rows="3" placeholder="Jelaskan kekurangan dokumen atau alasan penolakan..." class="w-full p-3 rounded-xl bg-surface-container-low border border-outline-variant/40 text-xs"></textarea>
                @error('rejectionReason') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('rejectVendorId', null)" class="px-4 py-2 rounded-xl border text-xs font-semibold">Batal</button>
                    <button wire:click="rejectVendor" class="px-4 py-2 rounded-xl bg-red-700 text-white text-xs font-semibold">Konfirmasi Tolak</button>
                </div>
            </div>
        </div>
    @endif
</div>
