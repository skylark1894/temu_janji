<?php

namespace App\Livewire\Mitra;

use App\Models\OrderItem;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ScheduleCalendar extends Component
{
    public $vendorId;
    public $currentYear;
    public $currentMonth;
    public $selectedDate = null;
    public $monthlyQuota = 8;
    public $successMessage = null;
    public $errorMessage = null;

    public function mount()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);

        $this->vendorId = $vendor ? $vendor->id : null;
        $this->currentYear = (int) now()->year;
        $this->currentMonth = (int) now()->month;
    }

    public function prevMonth()
    {
        $dt = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentYear = $dt->year;
        $this->currentMonth = $dt->month;
    }

    public function nextMonth()
    {
        $dt = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentYear = $dt->year;
        $this->currentMonth = $dt->month;
    }

    public function toggleDate($dateString)
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        if (!$vendor) {
            return;
        }

        $existing = VendorAvailability::where('vendor_id', $vendor->id)
            ->where('date', $dateString)
            ->first();

        // BR-08 / FR-30: Protect dates locked by confirmed/DP-paid orders from accidental manual unlock
        if ($existing && $existing->status === 'booked') {
            $this->errorMessage = "Tanggal {$dateString} terkunci oleh pesanan terverifikasi ({$existing->notes}). Slot hanya dapat dilepas apabila pesanan dibatalkan/ditolak.";
            return;
        }

        if ($existing && $existing->status === 'blocked') {
            $existing->update(['status' => 'available', 'notes' => 'Tersedia untuk reservasi']);
            $this->successMessage = "Tanggal {$dateString} dibuka kembali sebagai Tersedia.";
        } else {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $vendor->id, 'date' => $dateString],
                ['status' => 'blocked', 'notes' => 'Diblokir manual oleh vendor']
            );
            $this->successMessage = "Tanggal {$dateString} ditandai sebagai Diblokir (FR-11).";
        }

        $this->selectedDate = $dateString;
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function render()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));

        $startOfMonth = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $monthName = $startOfMonth->translatedFormat('F Y');

        $availabilities = VendorAvailability::where('vendor_id', $vendor?->id)
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get()
            ->keyBy(fn ($item) => Carbon::parse($item->date)->toDateString());

        $bookedItemsThisMonth = OrderItem::with('order')
            ->where('vendor_id', $vendor?->id)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->whereHas('order', function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereIn('status', ['dp_paid', 'confirmed', 'fully_paid', 'completed'])
                  ->whereBetween('event_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()]);
            })
            ->get()
            ->keyBy(fn ($item) => Carbon::parse($item->order->event_date)->toDateString());

        $bookedDaysCount = $bookedItemsThisMonth->count();

        $daysInMonth = $startOfMonth->daysInMonth;
        $firstDayOfWeek = $startOfMonth->dayOfWeekIso;
        $calendarDays = [];

        for ($i = 1; $i < $firstDayOfWeek; $i++) {
            $calendarDays[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, $day);
            $dateStr = $date->toDateString();

            $orderItem = $bookedItemsThisMonth->get($dateStr);
            $avail = $availabilities->get($dateStr);

            $status = 'available';
            $label = null;

            if ($orderItem || ($avail && $avail->status === 'booked')) {
                $status = 'booked';
                $label = $orderItem?->order?->couple_name ?? ($avail?->notes ?? 'Terpesan');
            } elseif ($avail && $avail->status === 'blocked') {
                $status = 'blocked';
                $label = 'Diblokir';
            }

            $calendarDays[] = [
                'day' => $day,
                'date' => $dateStr,
                'status' => $status,
                'label' => $label,
                'isToday' => $date->isToday(),
            ];
        }

        return view('livewire.mitra.schedule-calendar', [
            'vendor' => $vendor,
            'monthName' => $monthName,
            'calendarDays' => $calendarDays,
            'bookedDaysCount' => $bookedDaysCount,
        ])->layout('components.layouts.mitra', [
            'title' => 'Ketersediaan Jadwal - Mitra Temu Janji'
        ]);
    }
}
