<div class="flex flex-col w-full text-on-surface">
    <!-- Editorial Top Space & Header Section -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-secondary-container/60">
            <div>
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-3">
                    <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                    <span class="text-secondary/60">/</span>
                    <span class="text-primary font-medium">AI Planner (RAG + Gemini)</span>
                </nav>
                <h1 class="font-headline-lg text-headline-lg tracking-tight text-primary font-serif">
                    AI Wedding Planner
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant mt-2 max-w-2xl">
                    Tentukan anggaran, kapasitas tamu, lokasi, tanggal, dan konsep acara Anda — lalu klik tombol analisis untuk menyusun 3 rekomendasi paket pernikahan dari data katalog vendor aktif.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 self-start md:self-auto">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-low text-primary shadow-sm border border-secondary-container/80">
                    <span class="material-symbols-outlined text-base text-amber-600">auto_awesome</span>
                    <span class="font-label-sm text-label-sm tracking-wide font-semibold">
                        @if($hasSubmitted && $llmSource === 'gemini')
                            Gemini {{ $llmModel ?: 'Flash' }} + Vector RAG
                        @elseif($hasSubmitted && $llmSource === 'fallback')
                            Mode Optimizer Terstruktur (Fallback)
                        @else
                            {{ $catalogStats['vendors'] }} Vendor &bull; {{ $catalogStats['packages'] }} Paket Aktif
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Validation / Fallback Notices -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12">
        @if($validationError)
            <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-medium flex items-center gap-3">
                <span class="material-symbols-outlined text-red-600 shrink-0">error</span>
                <span>{{ $validationError }}</span>
            </div>
        @endif

        @if($hasSubmitted && $fallbackNotice)
            <div class="mb-5 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm font-medium flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-700 shrink-0">info</span>
                <span>{{ $fallbackNotice }}</span>
            </div>
        @endif
    </section>

    <!-- Main Planner Two-Column Grid -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            <!-- KOLOM KIRI: Form Input + Extracted Preferences + RAG Chat -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <form wire:submit="generateRecommendations" class="bg-surface-container rounded-2xl p-6 lg:p-7 shadow-sm flex flex-col gap-5 border border-secondary-container/70">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
                                <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Form Parameter Pernikahan</h2>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                Seluruh rekomendasi paket dijamin ≤ anggaran Anda (BR-01).
                            </p>
                        </div>
                        @if($hasSubmitted)
                            <button type="button" wire:click="resetPlanner" class="text-xs font-semibold text-secondary hover:text-primary underline underline-offset-4 shrink-0">
                                Reset Hasil
                            </button>
                        @else
                            <span class="material-symbols-outlined text-secondary text-2xl">tune</span>
                        @endif
                    </div>

                    <!-- Budget Input & Slider -->
                    <div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm border border-secondary-container/60">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-label-md text-label-md text-primary font-semibold">Target Anggaran Total</span>
                            <span class="font-label-sm text-label-sm text-emerald-700 font-semibold">Batas Keras (≤ Budget)</span>
                        </div>
                        <div class="flex items-center gap-2 my-2">
                            <span class="font-headline-md text-headline-md text-primary font-bold">Rp</span>
                            <input type="number"
                                   wire:model.live.debounce.300ms="targetBudget"
                                   min="10000000"
                                   step="1000000"
                                   class="w-full bg-transparent text-2xl md:text-3xl font-bold text-primary tracking-tight font-serif border-b border-secondary-container/70 focus:outline-none focus:border-primary pb-1">
                        </div>
                        <span class="text-xs text-secondary block">
                            Terbaca: <strong>Rp {{ number_format((int) $targetBudget, 0, ',', '.') }}</strong>
                        </span>

                        <div class="relative w-full pt-3 pb-2">
                            <input type="range"
                                   wire:model.live.debounce.150ms="targetBudget"
                                   min="40000000"
                                   max="250000000"
                                   step="5000000"
                                   class="w-full accent-primary bg-surface-container-high h-2 rounded-full cursor-pointer appearance-none focus:outline-none">
                            <div class="flex justify-between items-center text-secondary font-label-sm text-label-sm mt-2">
                                <span>Rp 40 Jt</span>
                                <span class="text-primary font-semibold">Min Ideal: Rp 45 Jt+</span>
                                <span>Rp 250 Jt</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">
                            @foreach([50000000 => '50 Jt', 80000000 => '80 Jt', 120000000 => '120 Jt', 150000000 => '150 Jt', 200000000 => '200 Jt'] as $val => $lbl)
                                <button type="button"
                                        wire:click="setBudget({{ $val }})"
                                        class="px-3 py-1.5 rounded-lg {{ (int)$targetBudget === $val ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container text-primary hover:bg-surface-container-high' }} font-label-sm text-label-sm transition-colors">
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tamu & Kota (Dinamis dari Data Vendor Sistem) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                            <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2 font-semibold">Jumlah Tamu</label>
                            <div class="flex items-center justify-between gap-2">
                                <input type="number" wire:model.live.debounce.300ms="guestCount" min="20" max="2000" class="w-24 bg-transparent font-headline-sm text-headline-sm text-primary font-serif border-b border-secondary/40 focus:outline-none focus:border-primary">
                                <span class="font-body-sm text-body-sm text-secondary">Pax</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant mt-1.5">± {{ round(max(20, (int)$guestCount) / 2) }} undangan</p>
                        </div>

                        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                            <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2 font-semibold">Prioritas Kota</label>
                            <div class="relative">
                                <select wire:model="city" class="w-full bg-transparent font-body-md text-body-md text-primary font-medium appearance-none focus:outline-none cursor-pointer pr-6">
                                    <option value="all">Semua Kota (Terbaik)</option>
                                    @foreach($availableCities as $cityOption)
                                        <option value="{{ $cityOption }}">{{ $cityOption }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-0 top-1/2 -translate-y-1/2 text-primary pointer-events-none text-xl">expand_more</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant mt-1.5">Berdasarkan kota vendor aktif</p>
                        </div>
                    </div>

                    <!-- Tanggal Acara -->
                    <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Tanggal Acara Rencana</label>
                            <span class="material-symbols-outlined text-primary text-lg">calendar_today</span>
                        </div>
                        <div class="flex items-center justify-between py-1 gap-3">
                            <input type="date" wire:model="eventDate" class="bg-transparent font-headline-sm text-headline-sm text-primary font-serif focus:outline-none">
                            <span class="px-2.5 py-1 bg-surface-container rounded font-label-sm text-label-sm text-primary shrink-0">Cek Slot BR-04</span>
                        </div>
                    </div>

                    <!-- Nuansa & Konsep -->
                    <div>
                        <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2 font-semibold">Nuansa &amp; Konsep Acara</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Rustic', 'Outdoor Garden', 'Modern Minimalist', 'Tradisional Elegan', 'Classic Ballroom'] as $theme)
                                <button type="button"
                                        wire:click="toggleTheme('{{ $theme }}')"
                                        class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm transition-all shadow-sm {{ $selectedTheme === $theme ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container-high' }}">
                                    {{ $theme }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Konsep Bebas + Submit Trigger -->
                    <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                        <div class="flex items-center justify-between mb-2">
                            <label class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Catatan Konsep Impian (Opsional)</label>
                            <span class="font-label-sm text-label-sm text-secondary font-medium">Ekstraksi Gemini</span>
                        </div>
                        <textarea wire:model="conceptNotes"
                                  rows="3"
                                  class="w-full bg-surface-container/40 p-3 rounded-lg font-body-sm text-body-sm text-primary placeholder:text-on-surface-variant/70 focus:outline-none focus:bg-surface-container/70 resize-none transition-colors border border-secondary-container/40"
                                  placeholder="Contoh: konsep botanical garden outdoor hangat, katering nusantara, foto drone sinematik, musik akustik..."></textarea>

                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="generateRecommendations"
                                class="mt-3 w-full py-3.5 px-5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-neutral-800 transition-all shadow-md flex items-center justify-center gap-2 disabled:opacity-70">
                            <span wire:loading.remove wire:target="generateRecommendations" class="material-symbols-outlined text-[18px]">auto_awesome</span>
                            <span wire:loading wire:target="generateRecommendations" class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span>
                            <span wire:loading.remove wire:target="generateRecommendations">Susun 3 Rekomendasi Paket AI</span>
                            <span wire:loading wire:target="generateRecommendations">Menganalisis Katalog &amp; Menyusun 3 Paket...</span>
                        </button>
                    </div>
                </form>

                <!-- Extracted AI Preferences & Retrieved RAG Context (Only shown after submit) -->
                @if($hasSubmitted)
                    <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-secondary-container/70 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-lg">hub</span>
                                <h3 class="font-label-md text-label-md text-primary font-semibold">Konteks RAG &amp; Parameter Terekstrak</h3>
                            </div>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $llmSource === 'gemini' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-surface-container text-secondary' }}">
                                {{ $llmSource === 'gemini' ? 'Gemini Aktif' : 'Optimizer Katalog' }}
                            </span>
                        </div>

                        @if(!empty($extractedPreferences))
                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-secondary-container/50 space-y-2 text-xs">
                                @if(!empty($extractedPreferences['summary']))
                                    <p class="text-primary font-medium leading-relaxed">{{ $extractedPreferences['summary'] }}</p>
                                @endif
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-surface-container-lowest border border-secondary-container text-primary font-medium">Tema: {{ $extractedPreferences['theme'] ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-surface-container-lowest border border-secondary-container text-primary font-medium">Venue: {{ $extractedPreferences['venue_type'] ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-surface-container-lowest border border-secondary-container text-primary font-medium">Nuansa: {{ $extractedPreferences['tone'] ?? '-' }}</span>
                                </div>
                                @if(!empty($extractedPreferences['special_requests']))
                                    <div class="flex flex-wrap gap-1 pt-1">
                                        @foreach($extractedPreferences['special_requests'] as $req)
                                            <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[11px]">{{ $req }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if(!empty($ragSources))
                            <div>
                                <p class="text-[11px] uppercase tracking-wider font-semibold text-secondary mb-2">
                                    Dokumen RAG Katalog Teratas ({{ count($ragSources) }} rujukan sistem)
                                </p>
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                    @foreach($ragSources as $chunk)
                                        <div class="p-2.5 rounded-lg bg-surface-container-low/70 border border-secondary-container/40 flex items-center justify-between gap-2 text-xs">
                                            <div class="min-w-0">
                                                <span class="text-[10px] uppercase tracking-wider font-bold text-secondary">{{ str_replace('_', ' ', $chunk['source_type']) }}</span>
                                                <p class="font-medium text-primary truncate">{{ $chunk['title'] }}</p>
                                            </div>
                                            <span class="shrink-0 text-[11px] font-semibold px-2 py-0.5 rounded bg-surface-container-lowest text-primary border border-secondary-container/60">
                                                {{ number_format(($chunk['score'] ?? 0) * 100, 0) }}%
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Interactive RAG Gemini Consultant Chat -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-secondary-container/70">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-xl">smart_toy</span>
                            <h3 class="font-label-md text-label-md text-primary font-semibold">Konsultan Pernikahan RAG + Gemini</h3>
                        </div>
                        <span class="text-[11px] text-secondary">Berbasis Data Katalog</span>
                    </div>

                    @if(count($aiAnswers) > 0)
                        <div class="space-y-3 mb-4 max-h-72 overflow-y-auto pr-1">
                            @foreach($aiAnswers as $ans)
                                <div class="bg-surface-container-low p-3.5 rounded-xl text-xs space-y-2 border border-secondary-container/50">
                                    <p class="font-semibold text-primary">Anda ({{ $ans['time'] }}): "{{ $ans['question'] }}"</p>
                                    <p class="text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $ans['answer'] }}</p>
                                    <div class="flex flex-wrap items-center gap-1.5 pt-1 border-t border-secondary-container/40">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-primary/10 text-primary">
                                            {{ ($ans['source_engine'] ?? 'fallback') === 'gemini' ? 'Gemini ' . ($ans['model'] ?? '') : 'RAG Fallback' }}
                                        </span>
                                        @foreach($ans['sources'] ?? [] as $src)
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-surface-container-lowest border border-secondary-container text-secondary truncate max-w-[180px]" title="{{ $src['title'] }}">
                                                {{ $src['title'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-on-surface-variant mb-3">
                            Tanyakan estimasi porsi katering, vendor yang cocok dengan tema, cara hemat biaya, atau aturan DP 30% &amp; Escrow Temu Janji.
                        </p>
                    @endif

                    <form wire:submit="askAiPlanner" class="flex items-center gap-2">
                        <input type="text"
                               wire:model="aiQuestion"
                               placeholder="Contoh: Katering apa yang cocok untuk 300 tamu?"
                               class="flex-1 bg-surface-container/50 px-3 py-2.5 rounded-xl text-xs text-primary focus:outline-none focus:ring-1 focus:ring-primary border border-secondary-container/50">
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="askAiPlanner"
                                class="px-4 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors shrink-0">
                            <span wire:loading.remove wire:target="askAiPlanner">Tanya</span>
                            <span wire:loading wire:target="askAiPlanner">...</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: Hasil 3 Rekomendasi Paket (Hanya Tampil Setelah Klik Submit) -->
            <div class="lg:col-span-7 flex flex-col gap-6">

                @if(!$hasSubmitted)
                    <!-- Initial Waiting State Before Submit -->
                    <div class="bg-surface-container-lowest rounded-3xl p-8 lg:p-12 shadow-sm border border-secondary-container/80 flex flex-col items-center text-center space-y-6">
                        <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center text-primary border border-secondary-container">
                            <span class="material-symbols-outlined text-3xl">auto_awesome</span>
                        </div>

                        <div class="max-w-lg space-y-2">
                            <span class="text-xs uppercase tracking-widest font-bold text-secondary block">Menunggu Input Rencana Anda</span>
                            <h2 class="font-headline-md text-2xl sm:text-3xl text-primary font-serif">
                                Isi Form di Samping &amp; Klik Susun Rekomendasi
                            </h2>
                            <p class="font-body-md text-sm text-on-surface-variant leading-relaxed">
                                Sistem belum menampilkan rekomendasi sebelum Anda menekan tombol <strong>"Susun 3 Rekomendasi Paket AI"</strong>. Setelah diklik, AI &amp; Optimizer akan merangkai <strong>3 pilihan paket</strong> berdasarkan data vendor &amp; layanan aktif di sistem saat ini.
                            </p>
                        </div>

                        <!-- Preview of the 3 Tiers to be Generated -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 w-full text-left pt-2">
                            <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/60 space-y-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">Opsi 1</span>
                                <h3 class="font-serif font-bold text-sm text-primary">Paket Hemat</h3>
                                <p class="text-[11px] text-on-surface-variant leading-relaxed">Kombinasi paling ekonomis seluruh kategori wajib dengan sisa anggaran terbesar.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-surface-container border-2 border-primary/30 space-y-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-primary">Opsi 2 &bull; Utama</span>
                                <h3 class="font-serif font-bold text-sm text-primary">Paket Rekomendasi</h3>
                                <p class="text-[11px] text-on-surface-variant leading-relaxed">Kombinasi paling seimbang sesuai konsep, kapasitas tamu, dan kualitas vendor.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/60 space-y-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">Opsi 3</span>
                                <h3 class="font-serif font-bold text-sm text-primary">Paket Premium</h3>
                                <p class="text-[11px] text-on-surface-variant leading-relaxed">Fasilitas &amp; tier layanan terlengkap dengan pemanfaatan budget maksimal.</p>
                            </div>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-center gap-4 text-xs text-secondary">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                {{ $catalogStats['vendors'] }} Vendor Terverifikasi Aktif
                            </span>
                            <span>&bull;</span>
                            <span>{{ $catalogStats['packages'] }} Paket Layanan di Database</span>
                            <span>&bull;</span>
                            <span>{{ $catalogStats['categories'] }} Kategori Acara</span>
                        </div>
                    </div>
                @else
                    <!-- Real-Time Sync Status Banner -->
                    <div class="bg-surface-container-low border border-secondary-container/80 rounded-xl px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-secondary text-lg">verified</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">
                                Hasil kurasi live database: vendor aktif (BR-03), kapasitas ≥ <strong>{{ $guestCount }} pax</strong> &amp; jadwal tersedia <strong>{{ date('d M Y', strtotime($eventDate ?: 'now')) }}</strong> (BR-04).
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs text-emerald-700 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>3 Paket Pilihan Siap</span>
                        </div>
                    </div>

                    @if(!($optimizationResult['success'] ?? false))
                        <!-- FR-20: Budget Insufficient / Availability Card -->
                        <div class="bg-surface-container-lowest rounded-2xl p-7 shadow-sm border-2 border-amber-300 space-y-5">
                            <div class="flex items-start gap-3">
                                <div class="w-11 h-11 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">savings</span>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Rekomendasi Penyesuaian Anggaran (FR-20)</span>
                                    <h3 class="font-headline-md text-headline-md text-primary font-serif mt-0.5">Kombinasi Paket Belum Memenuhi Batas Minimum</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                        {{ $optimizationResult['message'] ?? 'Anggaran belum mencukupi kombinasi seluruh kategori wajib.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 rounded-xl bg-surface-container-low border border-secondary-container/60">
                                    <span class="text-xs text-secondary block">Estimasi Budget Minimum Kategori Wajib</span>
                                    <span class="text-2xl font-bold font-serif text-primary">
                                        Rp {{ number_format((int) ($optimizationResult['min_budget_required'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </div>
                                @if(($optimizationResult['shortage'] ?? 0) > 0)
                                    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                                        <span class="text-xs text-amber-900 block">Kekurangan Dana</span>
                                        <span class="text-2xl font-bold font-serif text-amber-900">
                                            + Rp {{ number_format((int) $optimizationResult['shortage'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            @if(!empty($optimizationResult['suggestions']))
                                <ul class="space-y-2 text-xs sm:text-sm text-on-surface-variant bg-surface-container-low p-4 rounded-xl">
                                    @foreach($optimizationResult['suggestions'] as $sug)
                                        <li class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-primary text-base mt-0.5">tips_and_updates</span>
                                            <span>{{ $sug }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if(($optimizationResult['min_budget_required'] ?? 0) > $targetBudget)
                                <div class="flex flex-wrap gap-3">
                                    <button type="button"
                                            wire:click="applyMinimumBudget({{ (int) $optimizationResult['min_budget_required'] }})"
                                            class="py-3 px-6 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors flex items-center gap-2">
                                        <span class="material-symbols-outlined text-base">tune</span>
                                        <span>Terapkan Budget Minimum &amp; Susun Ulang (Rp {{ number_format((int) $optimizationResult['min_budget_required'], 0, ',', '.') }})</span>
                                    </button>
                                    <a href="{{ route('vendor.catalog') }}" class="py-3 px-5 rounded-xl border border-primary text-primary text-xs font-semibold hover:bg-surface-container-low transition-colors">
                                        Jelajahi Katalog Satuan
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Render 3 Distinct Recommendation Tiers -->
                        @foreach(['rekomendasi', 'hemat', 'premium'] as $idx => $tierKey)
                            @if(isset($packages[$tierKey]))
                                @php
                                    $tier = $packages[$tierKey];
                                    $isFeatured = $tierKey === 'rekomendasi';
                                    $exceeds = !empty($tier['exceeds_budget']);
                                @endphp

                                <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-7 transition-all {{ $isFeatured ? 'shadow-xl ring-2 ring-primary' : 'shadow-sm border border-secondary-container/80 hover:shadow-md' }}">
                                    <!-- Tier Header & Pricing -->
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-secondary-container/50">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <span class="px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold uppercase tracking-wider inline-flex items-center gap-1 {{ $isFeatured ? 'bg-primary text-on-primary' : 'bg-surface-container text-primary' }}">
                                                    @if($isFeatured)
                                                        <span class="material-symbols-outlined text-xs">verified</span>
                                                    @endif
                                                    Pilihan {{ $idx + 1 }} &bull; {{ $tier['badge'] }}
                                                </span>
                                                <span class="text-xs font-semibold text-primary bg-surface-container px-2.5 py-0.5 rounded-full">
                                                    Kecocokan {{ number_format($tier['score'], 1) }}%
                                                </span>
                                                @if(!empty($tier['has_custom_swap']))
                                                    <button type="button" wire:click="resetSwaps('{{ $tierKey }}')" class="text-xs underline text-secondary hover:text-primary font-medium">
                                                        Reset Swap
                                                    </button>
                                                @endif
                                            </div>
                                            <h3 class="font-headline-md text-headline-md text-primary font-serif">{{ $tier['name'] }}</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 leading-relaxed">
                                                {{ $tier['ai_explanation'] ?: $tier['desc'] }}
                                            </p>
                                        </div>
                                        <div class="text-left sm:text-right shrink-0">
                                            <span class="font-headline-lg text-2xl md:text-3xl font-bold text-primary block font-serif">
                                                Rp {{ number_format($tier['total_price'], 0, ',', '.') }}
                                            </span>
                                            @if($exceeds)
                                                <span class="inline-flex items-center gap-1 mt-1 font-label-sm text-label-sm text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5 rounded font-semibold">
                                                    Melebihi Budget +Rp {{ number_format($tier['over_budget_amount'], 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="inline-block mt-1 font-label-sm text-label-sm text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded font-medium">
                                                    Hemat / Sisa: Rp {{ number_format($tier['remaining_budget'], 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- FR-21 Over-budget Alert -->
                                    @if($exceeds)
                                        <div class="mt-3 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2">
                                            <span class="material-symbols-outlined text-red-600 text-base">warning</span>
                                            <span>Pergantian layanan manual membuat total melebihi anggaran sebesar Rp {{ number_format($tier['over_budget_amount'], 0, ',', '.') }}. Anda dapat mengganti kembali ke paket lebih hemat atau melanjutkan ke checkout.</span>
                                        </div>
                                    @endif

                                    <!-- Usage Progress Bar -->
                                    <div class="py-3">
                                        <div class="flex justify-between items-center font-label-sm text-label-sm mb-1.5 text-secondary">
                                            <span>Pemakaian Anggaran: <strong class="text-primary">{{ $tier['usage_percent'] }}%</strong></span>
                                            <span class="text-primary font-semibold">{{ count($tier['items']) }} Layanan Vendor Aktif</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                                            <div class="{{ $exceeds ? 'bg-red-600' : ($isFeatured ? 'bg-primary' : 'bg-secondary') }} h-full rounded-full transition-all"
                                                 style="width: {{ min(100, (float) $tier['usage_percent']) }}%"></div>
                                        </div>
                                    </div>

                                    <!-- Real Database Vendor & ServicePackage Breakdown Items -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1 pb-4">
                                        @foreach($tier['items'] as $item)
                                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-secondary-container/50 flex flex-col justify-between gap-2.5">
                                                <div class="flex items-start gap-3">
                                                    @if(!empty($item['image_url']))
                                                        <img src="{{ $item['image_url'] }}" alt="{{ $item['package_name'] }}" class="w-14 h-14 rounded-xl object-cover border border-secondary-container shrink-0">
                                                    @endif
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center justify-between gap-1">
                                                            <span class="font-label-sm text-[10px] text-secondary uppercase tracking-wider font-bold">{{ $item['category_name'] }}</span>
                                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-surface-container-lowest border border-secondary-container text-primary uppercase font-semibold">{{ $item['tier'] ?? 'standard' }}</span>
                                                        </div>
                                                        @if(!empty($item['vendor_slug']))
                                                            <a href="{{ route('vendor.detail', $item['vendor_slug']) }}" target="_blank" class="font-semibold text-sm text-primary hover:underline block truncate mt-0.5">
                                                                {{ $item['vendor_name'] }}
                                                            </a>
                                                        @else
                                                            <span class="font-semibold text-sm text-primary block truncate mt-0.5">{{ $item['vendor_name'] }}</span>
                                                        @endif
                                                        <span class="text-xs text-on-surface font-medium block truncate">{{ $item['package_name'] }}</span>
                                                        <div class="flex items-center justify-between mt-1">
                                                            <span class="font-serif font-bold text-sm text-primary">
                                                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                                                            </span>
                                                            <span class="text-[11px] text-secondary inline-flex items-center gap-0.5">
                                                                <span class="material-symbols-outlined text-[12px] text-amber-600 fill-1">star</span>
                                                                {{ number_format($item['rating'], 1) }} &bull; {{ $item['vendor_city'] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="flex items-center justify-between pt-2 border-t border-secondary-container/40 text-[11px]">
                                                    <span class="text-on-surface-variant">Kapasitas {{ number_format($item['pax']) }} {{ $item['unit'] ?? 'pax' }}</span>
                                                    <button type="button"
                                                            wire:click="openSwapModal('{{ $tierKey }}', {{ $item['category_id'] }})"
                                                            class="font-semibold text-primary hover:underline inline-flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">swap_horiz</span>
                                                        <span>Ganti Layanan</span>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Tier CTA -->
                                    <div class="pt-1">
                                        <button type="button"
                                                wire:click="selectPackageAndCheckout('{{ $tierKey }}')"
                                                class="w-full py-3.5 px-6 rounded-xl {{ $isFeatured ? 'bg-primary text-on-primary hover:bg-neutral-800 shadow-md' : 'bg-surface-container text-primary hover:bg-surface-container-high border border-secondary-container' }} font-label-md text-label-md transition-colors flex items-center justify-center gap-2 font-semibold">
                                            <span>Pilih {{ $tier['name'] }} &amp; Lanjut Checkout (DP 30%: Rp {{ number_format((int) round($tier['total_price'] * 0.30), 0, ',', '.') }})</span>
                                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </section>

    <!-- FR-22: Side-by-Side Comparison Matrix (Only shown after submit with valid packages) -->
    @if($hasSubmitted && !empty($packages))
        <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 py-12 border-t border-secondary-container/60">
            <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-10 shadow-sm border border-secondary-container/80">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                    <div>
                        <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-1 font-semibold">FR-22 Perbandingan 3 Paket Pilihan</span>
                        <h2 class="font-headline-lg text-headline-lg tracking-tight text-primary font-serif">Matriks Perbandingan Paket Real-Time</h2>
                    </div>
                    <span class="font-label-sm text-label-sm text-emerald-700 font-semibold">Biaya Layanan Platform Pelanggan: Rp 0</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left font-body-sm text-body-sm text-primary border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-primary">
                                <th class="py-4 px-5 rounded-l-xl font-semibold">Aspek Evaluasi</th>
                                <th class="py-4 px-5 font-semibold">Paket Hemat</th>
                                <th class="py-4 px-5 bg-surface-container font-bold">Paket Rekomendasi</th>
                                <th class="py-4 px-5 rounded-r-xl font-semibold">Paket Premium</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-container/50">
                            <tr>
                                <td class="py-3.5 px-5 font-semibold">Total Biaya</td>
                                <td class="py-3.5 px-5 font-serif font-semibold">Rp {{ number_format($packages['hemat']['total_price'] ?? 0, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 bg-surface-container/30 font-serif font-bold">Rp {{ number_format($packages['rekomendasi']['total_price'] ?? 0, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 font-serif font-semibold">Rp {{ number_format($packages['premium']['total_price'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-5 font-medium">Sisa Anggaran</td>
                                <td class="py-3.5 px-5 text-emerald-700 font-medium">Rp {{ number_format($packages['hemat']['remaining_budget'] ?? 0, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 bg-surface-container/30 text-emerald-700 font-semibold">Rp {{ number_format($packages['rekomendasi']['remaining_budget'] ?? 0, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 text-emerald-700 font-medium">Rp {{ number_format($packages['premium']['remaining_budget'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-5 font-medium">Uang Muka (DP 30%)</td>
                                <td class="py-3.5 px-5">Rp {{ number_format((int) round(($packages['hemat']['total_price'] ?? 0) * 0.30), 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 bg-surface-container/30 font-semibold">Rp {{ number_format((int) round(($packages['rekomendasi']['total_price'] ?? 0) * 0.30), 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5">Rp {{ number_format((int) round(($packages['premium']['total_price'] ?? 0) * 0.30), 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-5 font-medium">Skor Kecocokan</td>
                                <td class="py-3.5 px-5">{{ number_format($packages['hemat']['score'] ?? 0, 1) }}%</td>
                                <td class="py-3.5 px-5 bg-surface-container/30 font-semibold">{{ number_format($packages['rekomendasi']['score'] ?? 0, 1) }}%</td>
                                <td class="py-3.5 px-5">{{ number_format($packages['premium']['score'] ?? 0, 1) }}%</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-5 font-medium">Jumlah Kategori Terpenuhi</td>
                                <td class="py-3.5 px-5">{{ count($packages['hemat']['items'] ?? []) }} vendor</td>
                                <td class="py-3.5 px-5 bg-surface-container/30 font-semibold">{{ count($packages['rekomendasi']['items'] ?? []) }} vendor</td>
                                <td class="py-3.5 px-5">{{ count($packages['premium']['items'] ?? []) }} vendor</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif

    <!-- FR-23: Saved Recommendation History (Logged-in users) -->
    @auth
        @if($histories->isNotEmpty())
            <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 pb-16">
                <div class="bg-surface-container rounded-2xl p-6 border border-secondary-container/70">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary font-serif">Riwayat Rekomendasi AI Anda (FR-23)</h3>
                            <p class="text-xs text-on-surface-variant">Klik untuk memuat ulang 3 rekomendasi paket yang pernah Anda susun.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($histories as $hist)
                            <div class="p-4 rounded-xl bg-surface-container-lowest border border-secondary-container/60 flex flex-col justify-between gap-3">
                                <div class="text-xs space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-primary">Rp {{ number_format($hist->budget, 0, ',', '.') }}</span>
                                        <span class="text-[11px] text-secondary">{{ $hist->created_at?->format('d M Y H:i') }}</span>
                                    </div>
                                    <p class="text-on-surface-variant">{{ $hist->guest_count }} tamu • {{ $hist->city }}</p>
                                    <p class="text-secondary line-clamp-2">{{ $hist->raw_text }}</p>
                                </div>
                                <button type="button"
                                        wire:click="loadHistory({{ $hist->id }})"
                                        class="w-full py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary text-xs font-semibold transition-colors">
                                    Muat Ulang Rencana Ini
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endauth

    <!-- FR-21 Swap Service Modal -->
    @if($swapModalOpen)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-secondary-container max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between pb-4 border-b border-secondary-container/60">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-primary font-serif">Pilih Alternatif Layanan dari Katalog (FR-21)</h3>
                        <p class="text-xs text-on-surface-variant mt-0.5">Paket {{ ucfirst($swapTierKey) }} — Seluruh layanan aktif dengan slot tersedia ditampilkan.</p>
                    </div>
                    <button type="button" wire:click="closeSwapModal" class="p-1.5 rounded-full hover:bg-surface-container text-secondary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <div class="overflow-y-auto py-4 space-y-3">
                    @forelse($alternatives as $alt)
                        @php
                            $currentPkgId = $customOverrides[$swapTierKey][$swapCategoryId]
                                ?? collect($packages[$swapTierKey]['items'] ?? [])->firstWhere('category_id', $swapCategoryId)['service_package_id']
                                ?? null;
                            $isCurrent = (int) $currentPkgId === (int) $alt['service_package_id'];
                        @endphp
                        <div class="p-4 rounded-xl border {{ $isCurrent ? 'border-primary bg-surface-container-low' : 'border-secondary-container/60 bg-surface-container-lowest' }} flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if(!empty($alt['image_url']))
                                    <img src="{{ $alt['image_url'] }}" alt="{{ $alt['package_name'] }}" class="w-12 h-12 rounded-lg object-cover border border-secondary-container shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-sm text-primary truncate">{{ $alt['vendor_name'] }}</span>
                                        <span class="text-[11px] px-2 py-0.5 rounded bg-surface-container text-secondary shrink-0">{{ $alt['vendor_city'] }}</span>
                                    </div>
                                    <p class="text-xs text-primary/90 font-medium mt-0.5 truncate">{{ $alt['package_name'] }}</p>
                                    <p class="text-[11px] text-on-surface-variant mt-0.5">
                                        Kapasitas {{ number_format($alt['pax']) }} {{ $alt['unit'] ?? 'pax' }} • Rating {{ number_format($alt['rating'], 1) }}★
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-bold font-serif text-sm text-primary block">
                                    Rp {{ number_format($alt['price'], 0, ',', '.') }}
                                </span>
                                <button type="button"
                                        wire:click="applySwap({{ $alt['service_package_id'] }})"
                                        class="mt-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $isCurrent ? 'bg-emerald-600 text-white' : 'bg-primary text-on-primary hover:bg-neutral-800' }}">
                                    {{ $isCurrent ? 'Dipilih' : 'Pilih Layanan' }}
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-secondary text-center py-6">Tidak ada alternatif lain dalam kategori ini yang memenuhi kapasitas &amp; jadwal acara.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
