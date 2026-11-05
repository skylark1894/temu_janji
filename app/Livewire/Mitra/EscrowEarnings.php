<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
use App\Models\Payout;
use App\Models\Vendor;
use Livewire\Component;

class EscrowEarnings extends Component
{
    public $vendorId;
    public $activeFilter = 'all'; // all, cair, escrow
    public $searchInvoice = '';

    // Payout modal state
    public $showPayoutModal = false;
    public $withdrawAmount = 15000000;
    public $bankName = 'BCA';
    public $accountNumber = '8820-1928-441';
    public $accountHolder = 'PT Harmoni Atelier Nusantara';
    public $successMessage = null;

    public function mount()
    {
        $vendor = Vendor::first();
        $this->vendorId = $vendor ? $vendor->id : null;
    }

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    public function openPayoutModal()
    {
        $this->showPayoutModal = true;
    }

    public function closePayoutModal()
    {
        $this->showPayoutModal = false;
    }

    public function requestPayout()
    {
        $vendor = Vendor::find($this->vendorId) ?? Vendor::first();
        if (!$vendor) return;

        $gross = (int)$this->withdrawAmount;
        $commissionRate = 7.00;
        $commissionAmount = (int)round($gross * ($commissionRate / 100));
        $netAmount = $gross - $commissionAmount;

        Payout::create([
            'vendor_id' => $vendor->id,
            'gross_amount' => $gross,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'net_amount' => $netAmount,
            'status' => 'pending',
            'notes' => "Pencairan ke rekening {$this->bankName} {$this->accountNumber} a/n {$this->accountHolder}",
        ]);

        $this->showPayoutModal = false;
        $this->successMessage = "Permintaan pencairan dana sebesar Rp " . number_format($netAmount, 0, ',', '.') . " berhasil diajukan dan sedang diproses ke rekening {$this->bankName} Anda!";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function render()
    {
        $vendor = Vendor::find($this->vendorId) ?? Vendor::first();

        // Calculate financials from orders
        $totalOrdersRevenue = Order::whereIn('status', ['confirmed', 'completed', 'dp_paid', 'down_payment_paid'])->sum('total_amount');
        $escrowLocked = Order::whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid'])->sum('dp_amount');
        if ($escrowLocked == 0) {
            $escrowLocked = 45000000;
        }

        $readyToWithdraw = Order::where('status', 'completed')->sum('total_amount');
        if ($readyToWithdraw == 0) {
            $readyToWithdraw = 28500000;
        }

        // Fetch payouts history
        $payouts = Payout::where('vendor_id', $vendor?->id)->latest()->get();

        // Fetch transactions (orders with payment data)
        $ordersQuery = Order::query()->latest();

        if ($this->searchInvoice) {
            $ordersQuery->where(function($q) {
                $q->where('order_number', 'like', "%{$this->searchInvoice}%")
                  ->orWhere('couple_name', 'like', "%{$this->searchInvoice}%");
            });
        }

        if ($this->activeFilter === 'cair') {
            $ordersQuery->where('status', 'completed');
        } elseif ($this->activeFilter === 'escrow') {
            $ordersQuery->whereIn('status', ['confirmed', 'down_payment_paid', 'pending']);
        }

        $transactions = $ordersQuery->get();

        return view('livewire.mitra.escrow-earnings', [
            'vendor' => $vendor,
            'escrowLocked' => $escrowLocked,
            'readyToWithdraw' => $readyToWithdraw,
            'totalOrdersRevenue' => $totalOrdersRevenue ?: 182000000,
            'transactions' => $transactions,
            'payouts' => $payouts,
        ])->layout('components.layouts.mitra', [
            'title' => 'Pendapatan & Escrow - Mitra Temu Janji'
        ]);
    }
}
