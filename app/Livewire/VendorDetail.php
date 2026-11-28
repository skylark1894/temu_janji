<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Models\VendorAvailability;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class VendorDetail extends Component
{
    public Vendor $vendor;
    public $activeTab = 'deskripsi';
    public $selectedPackageId;
    public $bookingDate;
    public $guestCount = 300;
    public $notes = '';
    public $activeImageIndex = 0;
    public $detailPackageId = null;
    public $detailPackageImageIndex = 0;

    // Dynamic calendar navigation
    public $calendarYear;
    public $calendarMonth;
    public $bookingError = null;

    public function mount($slug = 'harmoni-gourmet-banquet')
    {
        $vendor = Vendor::with(['activePackages', 'reviews', 'activeSubscription.plan'])
            ->where('slug', $slug)
            ->firstOrFail();

        // FR-06: Only active vendors visible to public (unless owner or admin previewing)
        if ($vendor->status !== 'active' && Auth::id() !== $vendor->user_id && !Auth::user()?->isAdmin()) {
            abort(404);
        }

        $this->vendor = $vendor;

        $popular = $this->vendor->activePackages->firstWhere('is_popular', true);
        $this->selectedPackageId = $popular ? $popular->id : ($this->vendor->activePackages->first()->id ?? null);

        $defaultDate = now()->addMonths(2);
        $this->calendarYear = (int) $defaultDate->year;
        $this->calendarMonth = (int) $defaultDate->month;
        $this->bookingDate = $defaultDate->toDateString();
    }

    public function selectPackage($packageId)
    {
        $this->selectedPackageId = $packageId;
        $this->bookingError = null;
    }

    public function openPackageDetail(int $packageId): void
    {
        $pkg = $this->vendor->activePackages->firstWhere('id', $packageId);
        if ($pkg) {
            $this->selectedPackageId = $pkg->id;
            $this->detailPackageId = $pkg->id;
            $this->detailPackageImageIndex = 0;
            $this->bookingError = null;
        }
    }

    public function closePackageDetail(): void
    {
        $this->detailPackageId = null;
        $this->detailPackageImageIndex = 0;
    }

    public function getDetailPackageProperty()
    {
        return $this->detailPackageId
            ? $this->vendor->activePackages->firstWhere('id', $this->detailPackageId)
            : null;
    }

    public function prevMonth()
    {
        $dt = Carbon::createFromDate($this->calendarYear, $this->calendarMonth, 1)->subMonth();
        if ($dt->greaterThanOrEqualTo(now()->startOfMonth())) {
            $this->calendarYear = $dt->year;
            $this->calendarMonth = $dt->month;
        }
    }

    public function nextMonth()
    {
        $dt = Carbon::createFromDate($this->calendarYear, $this->calendarMonth, 1)->addMonth();
        $this->calendarYear = $dt->year;
        $this->calendarMonth = $dt->month;
    }

    public function selectDate($dateStr)
    {
        $this->bookingError = null;
        $date = Carbon::parse($dateStr);

        if ($date->isPast() || $date->isToday()) {
            $this->bookingError = 'Pilih tanggal acara di masa depan (minimal besok).';
            return;
        }

        if (!$this->vendor->isAvailableOn($dateStr)) {
            $this->bookingError = 'Tanggal ' . $date->format('d M Y') . ' sudah terpesan atau diblokir vendor. Pilih tanggal lain.';
            return;
        }

        $this->bookingDate = $dateStr;
    }

    public function increaseGuests()
    {
        $this->guestCount += 50;
    }

    public function decreaseGuests()
    {
        if ($this->guestCount > 100) {
            $this->guestCount -= 50;
        }
    }

    public function getSelectedPackageProperty()
    {
        return $this->vendor->activePackages->firstWhere('id', $this->selectedPackageId);
    }

    public function proceedToCheckout()
    {
        $this->bookingError = null;

        if (!$this->selectedPackageId) {
            $this->bookingError = 'Vendor belum memiliki paket layanan aktif yang dapat dipesan.';
            return;
        }

        $date = Carbon::parse($this->bookingDate);
        if ($date->isPast() || $date->isToday()) {
            $this->bookingError = 'Tanggal acara harus di masa depan.';
            return;
        }

        if (!$this->vendor->isAvailableOn($this->bookingDate)) {
            $this->bookingError = 'Maaf, tanggal tersebut baru saja terkunci atau tidak tersedia. Silakan pilih tanggal lain.';
            return;
        }

        return redirect()->route('checkout', [
            'vendor_id' => $this->vendor->id,
            'package_id' => $this->selectedPackageId,
            'event_date' => $this->bookingDate,
            'guests' => $this->guestCount,
            'notes' => $this->notes,
        ]);
    }

    public function render()
    {
        $startOfMonth = Carbon::createFromDate($this->calendarYear, $this->calendarMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $monthLabel = $startOfMonth->translatedFormat('F Y');

        $slots = VendorAvailability::where('vendor_id', $this->vendor->id)
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get()
            ->keyBy(fn ($s) => Carbon::parse($s->date)->toDateString());

        $calendarDays = [];
        $firstDow = $startOfMonth->dayOfWeekIso; // 1 Mon - 7 Sun
        for ($i = 1; $i < $firstDow; $i++) {
            $calendarDays[] = null;
        }

        for ($day = 1; $day <= $startOfMonth->daysInMonth; $day++) {
            $dt = Carbon::createFromDate($this->calendarYear, $this->calendarMonth, $day);
            $str = $dt->toDateString();
            $slot = $slots->get($str);
            $isUnavailable = ($slot && in_array($slot->status, ['booked', 'blocked'])) || $dt->isPast() || $dt->isToday();

            $calendarDays[] = [
                'day' => $day,
                'date' => $str,
                'unavailable' => $isUnavailable,
                'status' => $slot?->status ?? 'available',
                'selected' => $this->bookingDate === $str,
            ];
        }

        return view('livewire.vendor-detail', [
            'selectedPackage' => $this->selectedPackage,
            'detailPackage' => $this->detailPackage,
            'activePackages' => $this->vendor->activePackages,
            'calendarDays' => $calendarDays,
            'monthLabel' => $monthLabel,
            'planBadge' => $this->vendor->effectivePlan()?->badge_label,
        ])->layout('components.layouts.app', [
            'title' => $this->vendor->name . ' - Temu Janji Wedding Vendor'
        ]);
    }
}
