<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Carbon\Carbon;
use Livewire\Component;

class ScheduleCalendar extends Component
{
    public $vendorId;
    public $currentYear;
    public $currentMonth; // 1 - 12
    public $selectedDate = null;
    public $monthlyQuota = 8;
    public $successMessage = null;

    // Buffer setting toggle
    public $autoBufferEnabled = true;

    public function mount()
    {
        $vendor = Vendor::first();
        $this->vendorId = $vendor ? $vendor->id : null;
        $this->currentYear = (int)now()->year;
        $this->currentMonth = (int)now()->month;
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
        $vendor = Vendor::find($this->vendorId) ?? Vendor::first();
        if (!$vendor) return;

        $existing = VendorAvailability::where('vendor_id', $vendor->id)
            ->where('date', $dateString)
            ->first();

        if ($existing) {
            if ($existing->status === 'available') {
                $existing->update(['status' => 'booked', 'notes' => 'Diblokir manual studio']);
                $this->successMessage = "Tanggal {$dateString} berhasil ditandai sebagai Tidak Tersedia (Blokir Studio).";
            } else {
                $existing->update(['status' => 'available', 'notes' => 'Tersedia untuk reservasi']);
                $this->successMessage = "Tanggal {$dateString} berhasil dibuka kembali sebagai Tersedia.";
            }
        } else {
            VendorAvailability::create([
                'vendor_id' => $vendor->id,
                'date' => $dateString,
                'status' => 'booked',
                'notes' => 'Diblokir manual studio'
            ]);
            $this->successMessage = "Tanggal {$dateString} berhasil diblokir dari reservasi online.";
        }

        $this->selectedDate = $dateString;
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function render()
    {
        $vendor = Vendor::find($this->vendorId) ?? Vendor::first();

        $startOfMonth = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $monthName = $startOfMonth->translatedFormat('F Y');

        // Fetch bookings & availabilities for this month
        $availabilities = VendorAvailability::where('vendor_id', $vendor?->id)
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->date)->toDateString();
            });

        // Also fetch actual client orders in this month
        $ordersThisMonth = Order::whereBetween('event_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->event_date)->toDateString();
            });

        $bookedDaysCount = $ordersThisMonth->count();

        // Build calendar days array
        $daysInMonth = $startOfMonth->daysInMonth;
        $firstDayOfWeek = $startOfMonth->dayOfWeekIso; // 1 (Mon) to 7 (Sun)

        $calendarDays = [];

        // Leading blanks
        for ($i = 1; $i < $firstDayOfWeek; $i++) {
            $calendarDays[] = null;
        }

        // Days of current month
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, $day);
            $dateStr = $date->toDateString();

            $order = $ordersThisMonth->get($dateStr);
            $avail = $availabilities->get($dateStr);

            $status = 'available';
            $label = null;

            if ($order) {
                $status = 'wedding';
                $label = $order->couple_name;
            } elseif ($avail && $avail->status === 'booked') {
                $status = 'blocked';
                $label = $avail->notes ?? 'Blokir';
            } elseif ($date->dayOfWeekIso >= 6) {
                // Weekend popular slots
                $status = 'popular';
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
