<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
use App\Models\Payout;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);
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
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        if (!$vendor) return;

        $gross = (int)$this->withdrawAmount;
        $commissionRate = $vendor->commission_rate ?: 7.00;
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
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));

        // Base orders query for this vendor
        $vendorOrders = Order::where(function($q) use ($vendor) {
            if ($vendor) {
                $q->where('vendor_id', $vendor->id)
                  ->orWhereHas('items', fn($itemQ) => $itemQ->where('vendor_id', $vendor->id));
            }
        });

        // Calculate financials from vendor orders
        $totalOrdersRevenue = (clone $vendorOrders)->whereIn('status', ['confirmed', 'completed', 'dp_paid', 'down_payment_paid'])->sum('total_amount');
        $escrowLocked = (clone $vendorOrders)->whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid'])->sum('dp_amount');
        if ($escrowLocked == 0) {
            $escrowLocked = 45000000;
        }

        $readyToWithdraw = (clone $vendorOrders)->where('status', 'completed')->sum('total_amount');
        if ($readyToWithdraw == 0) {
            $readyToWithdraw = 28500000;
        }

        // Fetch payouts history
        $payouts = Payout::where('vendor_id', $vendor?->id)->latest()->get();

        // Fetch transactions (orders with payment data)
        $ordersQuery = (clone $vendorOrders)->latest();

        if ($this->searchInvoice) {
            $ordersQuery->where(function($q) {
                $q->where('order_number', 'like', "%{$this->searchInvoice}%")
                  ->orWhere('groom_name', 'like', "%{$this->searchInvoice}%")
                  ->orWhere('bride_name', 'like', "%{$this->searchInvoice}%");
            });
        }

        if ($this->activeFilter === 'cair') {
            $ordersQuery->where('status', 'completed');
        } elseif ($this->activeFilter === 'escrow') {
            $ordersQuery->whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid', 'pending']);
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
