<div class="max-w-7xl mx-auto px-6 lg:px-10 py-10 space-y-6">
    <div class="border-b border-outline-variant/30 pb-6">
        <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">UC-15 &bull; FR-09 &amp; BR-05</span>
        <h1 class="font-serif text-3xl font-bold text-on-surface">Kelola Kategori Layanan &amp; Alokasi Budget</h1>
        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Atur penanda kategori wajib/opsional beserta batas min/maks persentase anggaran.</p>
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex justify-between">
            <span>{{ $successMessage }}</span>
            <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <form wire:submit="saveCategory" class="lg:col-span-4 bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/30 shadow-sm space-y-4 text-xs">
            <h2 class="font-serif font-bold text-lg text-on-surface">{{ $editingId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>

            <div>
                <label class="font-semibold block mb-1">Nama Kategori *</label>
                <input wire:model.defer="name" type="text" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                @error('name') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="font-semibold block mb-1">Slug URL</label>
                <input wire:model.defer="slug" type="text" placeholder="otomatis jika kosong" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                @error('slug') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-semibold block mb-1">Min Budget (%)</label>
                    <input wire:model.defer="minBudgetPercent" type="number" step="0.5" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Max Budget (%)</label>
                    <input wire:model.defer="maxBudgetPercent" type="number" step="0.5" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                </div>
            </div>
            @error('maxBudgetPercent') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror

            <div>
                <label class="font-semibold block mb-1">Nama Ikon Material</label>
                <input wire:model.defer="icon" type="text" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input wire:model="isRequired" type="checkbox" class="rounded text-primary">
                    <span class="font-semibold">Kategori Wajib pada Paket Pernikahan (BR-02)</span>
                </label>
            </div>

            <div>
                <label class="font-semibold block mb-1">Deskripsi</label>
                <textarea wire:model.defer="description" rows="2" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs"></textarea>
            </div>

            <div class="flex gap-2">
                @if($editingId)
                    <button wire:click="resetForm" type="button" class="px-4 py-2 rounded-xl border text-xs font-semibold">Batal</button>
                @endif
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-primary text-on-primary font-semibold text-xs hover:bg-neutral-800">
                    {{ $editingId ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                </button>
            </div>
        </form>

        <div class="lg:col-span-8 bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="p-4 uppercase text-on-surface-variant">Kategori</th>
                        <th class="p-4 uppercase text-on-surface-variant">Sifat</th>
                        <th class="p-4 uppercase text-on-surface-variant">Batas Budget (%)</th>
                        <th class="p-4 uppercase text-on-surface-variant">Vendor</th>
                        <th class="p-4 uppercase text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-base">{{ $cat->icon ?? 'category' }}</span>
                                    <span class="font-bold text-on-surface">{{ $cat->name }}</span>
                                </div>
                                <span class="text-[11px] text-on-surface-variant">{{ $cat->slug }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cat->is_required ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $cat->is_required ? 'Wajib' : 'Opsional' }}
                                </span>
                            </td>
                            <td class="p-4 font-semibold">{{ $cat->min_budget_percent }}% – {{ $cat->max_budget_percent }}%</td>
                            <td class="p-4">{{ $cat->vendors_count }} Vendor</td>
                            <td class="p-4 text-right space-x-2">
                                <button wire:click="startEdit({{ $cat->id }})" class="text-primary font-semibold hover:underline">Edit</button>
                                <button wire:click="deleteCategory({{ $cat->id }})" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
