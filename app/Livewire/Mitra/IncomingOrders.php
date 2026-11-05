<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
use App\Models\Vendor;
use Livewire\Component;

class IncomingOrders extends Component
{
    public $activeFilter = 'all'; // all, menunggu, escrow, selesai
    public $selectedOrderForBrief = null;
    public $successMessage = null;

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    public function acceptOrder($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => 'confirmed']);
            $this->successMessage = "Pesanan untuk pasangan {$order->couple_name} berhasil dikonfirmasi! Jadwal resmi terkunci dan invoice DP diterbitkan.";
            $this->dispatch('toast', message: $this->successMessage);
        }
    }

    public function markAsCompleted($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => 'completed']);
            $this->successMessage = "Layanan untuk {$order->couple_name} telah selesai dilaksanakan! Dana escrow dipindahkan ke saldo siap cair.";
            $this->dispatch('toast', message: $this->successMessage);
        }
    }

    public function rejectOrder($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->update(['status' => 'cancelled']);
            $this->successMessage = "Pesanan untuk {$order->couple_name} telah ditolak. Slot jadwal kembali dibuka.";
            $this->dispatch('toast', message: $this->successMessage);
        }
    }

    public function openBriefModal($orderId)
    {
        $this->selectedOrderForBrief = Order::find($orderId);
    }

    public function closeBriefModal()
    {
        $this->selectedOrderForBrief = null;
    }

    public function render()
    {
        $vendor = Vendor::first();

        // Query orders based on active filter
        $query = Order::query()->latest();

        if ($this->activeFilter === 'menunggu') {
            $query->where('status', 'pending');
        } elseif ($this->activeFilter === 'escrow') {
            $query->whereIn('status', ['confirmed', 'down_payment_paid']);
        } elseif ($this->activeFilter === 'selesai') {
            $query->where('status', 'completed');
        }

        $orders = $query->get();

        // Count totals for tabs
        $countAll = Order::count();
        $countMenunggu = Order::where('status', 'pending')->count();
        $countEscrow = Order::whereIn('status', ['confirmed', 'down_payment_paid'])->count();
        $countSelesai = Order::where('status', 'completed')->count();

        return view('livewire.mitra.incoming-orders', [
            'vendor' => $vendor,
            'orders' => $orders,
            'countAll' => $countAll,
            'countMenunggu' => $countMenunggu,
            'countEscrow' => $countEscrow,
            'countSelesai' => $countSelesai,
        ])->layout('components.layouts.mitra', [
            'title' => 'Pesanan Masuk - Mitra Temu Janji'
        ]);
    }
}

