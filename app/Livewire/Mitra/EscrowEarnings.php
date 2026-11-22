<?php

namespace App\Livewire\Mitra;

use App\Models\OrderItem;
use App\Models\Payout;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EscrowEarnings extends Component
{
    public $vendorId;
    public $activeFilter = 'all'; // all, pending, paid, cancelled
    public $searchInvoice = '';

    // Bank Info Modal (Payouts are created on lunas & recorded paid manually by Admin per SRS 1.4 / FR-35)
    public $showBankModal = false;
    public $bankName = '';
    public $accountNumber = '';
    public $accountHolder = '';
    public $successMessage = null;
    public $errorMessage = null;

    public function mount()
    {
        $vendor = $this->resolveVendor();
        if ($vendor) {
            $this->vendorId = $vendor->id;
            $this->bankName = $vendor->bank_name ?? 'BCA';
            $this->accountNumber = $vendor->bank_account_number ?? '';
            $this->accountHolder = $vendor->bank_account_holder ?? $vendor->name;
        }
    }

    protected function resolveVendor(): ?Vendor
    {
        $user = Auth::user();
        return $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
    }

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    public function openBankModal()
    {
        $this->showBankModal = true;
    }

    public function closeBankModal()
    {
        $this->showBankModal = false;
    }

    public function saveBankDetails()
    {
        $this->validate([
            'bankName' => 'required|string|max:100',
            'accountNumber' => 'required|string|max:50',
            'accountHolder' => 'required|string|max:150',
        ]);

        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $vendor->update([
            'bank_name' => $this->bankName,
            'bank_account_number' => $this->accountNumber,
            'bank_account_holder' => $this->accountHolder,
        ]);

        $this->showBankModal = false;
        $this->successMessage = "Informasi rekening tujuan pencairan ({$this->bankName} - {$this->accountNumber}) berhasil disimpan untuk Admin.";
    }

    public function exportCsv()
    {
        $this->errorMessage = null;
        $vendor = $this->resolveVendor();
        $plan = $vendor?->effectivePlan();

        // BM Sec 3: CSV Export is restricted to Premium plan
        if (!$plan || !$plan->has_csv_export) {
            $this->errorMessage = 'Fitur ekspor CSV pendapatan & komisi khusus untuk paket Premium. Silakan upgrade paket Anda di menu Paket Langganan.';
            return null;
        }

        $payouts = Payout::with(['orderItem.order', 'orderItem.package'])
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->get();

        $filename = 'laporan-pendapatan-' . ($vendor->slug ?? 'vendor') . '-' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($payouts) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order Number', 'Paket', 'Tanggal Acara', 'Nilai Bruto', 'Tarif Komisi (%)', 'Potongan Komisi', 'Pendapatan Bersih', 'Status Payout', 'Referensi Transfer', 'Tanggal Dibayar']);
            foreach ($payouts as $p) {
                fputcsv($handle, [
                    $p->orderItem?->order?->order_number ?? '-',
                    $p->orderItem?->package?->name ?? '-',
                    $p->orderItem?->order?->event_date?->format('Y-m-d') ?? '-',
                    $p->gross_amount,
                    $p->commission_rate,
                    $p->commission_amount,
                    $p->net_amount,
                    $p->status,
                    $p->transfer_reference ?? '-',
                    $p->paid_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function render()
    {
        $vendor = $this->resolveVendor();
        $activePlan = $vendor?->effectivePlan();

        // Real aggregated values without hardcoded fake numbers (FR-34, FR-38)
        $dpEscrowLocked = OrderItem::where('vendor_id', $vendor?->id)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->whereHas('order', fn ($q) => $q->whereIn('status', ['dp_paid', 'confirmed']))
            ->sum('price');

        $payoutPending = Payout::where('vendor_id', $vendor?->id)
            ->where('status', 'pending')
            ->sum('net_amount');

        $payoutPaid = Payout::where('vendor_id', $vendor?->id)
            ->where('status', 'paid')
            ->sum('net_amount');

        $totalCommissionPaidOrDue = Payout::where('vendor_id', $vendor?->id)
            ->where('status', '!=', 'cancelled')
            ->sum('commission_amount');

        $payoutQuery = Payout::with(['orderItem.order', 'orderItem.package', 'paidByAdmin'])
            ->where('vendor_id', $vendor?->id)
            ->latest();

        if ($this->activeFilter !== 'all') {
            $payoutQuery->where('status', $this->activeFilter);
        }

        if ($this->searchInvoice) {
            $s = $this->searchInvoice;
            $payoutQuery->whereHas('orderItem.order', function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('groom_name', 'like', "%{$s}%")
                  ->orWhere('bride_name', 'like', "%{$s}%");
            });
        }

        $payouts = $payoutQuery->get();

        return view('livewire.mitra.escrow-earnings', [
            'vendor' => $vendor,
            'activePlan' => $activePlan,
            'dpEscrowLocked' => (int) $dpEscrowLocked,
            'payoutPending' => (int) $payoutPending,
            'payoutPaid' => (int) $payoutPaid,
            'totalCommission' => (int) $totalCommissionPaidOrDue,
            'payouts' => $payouts,
        ])->layout('components.layouts.mitra', [
            'title' => 'Pendapatan & Escrow - Mitra Temu Janji'
        ]);
    }
}
