<?php

namespace App\Livewire\Mitra;

use App\Models\OrderItem;
use App\Models\Vendor;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class IncomingOrders extends Component
{
    public $activeFilter = 'all'; // all, pending, confirmed, completed, rejected
    public $selectedItemForBrief = null;
    public $rejectModalItemId = null;
    public $rejectionReason = '';
    public $successMessage = null;
    public $errorMessage = null;

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    protected function resolveVendor(): ?Vendor
    {
        $user = Auth::user();
        return $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);
    }

    public function acceptItem($itemId, OrderService $orderService)
    {
        $this->resetAlerts();
        $vendor = $this->resolveVendor();
        $item = OrderItem::with(['order.user', 'vendor'])
            ->where('vendor_id', $vendor?->id)
            ->findOrFail($itemId);

        $orderService->confirmOrderItem($item);
        $this->successMessage = "Layanan untuk pesanan #{$item->order?->order_number} berhasil dikonfirmasi!";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function openRejectModal($itemId)
    {
        $this->resetAlerts();
        $vendor = $this->resolveVendor();
        $item = OrderItem::where('vendor_id', $vendor?->id)->findOrFail($itemId);
        $this->rejectModalItemId = $item->id;
        $this->rejectionReason = '';
    }

    public function confirmRejectItem(OrderService $orderService)
    {
        $this->validate([
            'rejectionReason' => 'required|min:5',
        ], [
            'rejectionReason.required' => 'Alasan penolakan wajib diisi agar Admin dan pelanggan mendapat informasi jelas.',
            'rejectionReason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $vendor = $this->resolveVendor();
        $item = OrderItem::with(['order.user', 'vendor', 'payout'])
            ->where('vendor_id', $vendor?->id)
            ->findOrFail($this->rejectModalItemId);

        $orderService->rejectOrderItem($item, $this->rejectionReason);

        $this->rejectModalItemId = null;
        $this->rejectionReason = '';
        $this->successMessage = "Item pesanan #{$item->order?->order_number} ditolak. Slot jadwal dilepaskan dan Admin telah diberitahu (BR-09).";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function completeItem($itemId, OrderService $orderService)
    {
        $this->resetAlerts();
        $vendor = $this->resolveVendor();
        $item = OrderItem::with(['order.user', 'vendor'])
            ->where('vendor_id', $vendor?->id)
            ->findOrFail($itemId);

        if (!$orderService->completeOrderItem($item)) {
            $this->errorMessage = 'Item hanya dapat ditandai selesai setelah pesanan berstatus Lunas (fully_paid).';
            return;
        }

        $this->successMessage = "Layanan pesanan #{$item->order?->order_number} ditandai selesai! Pelanggan kini dapat memberikan ulasan.";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function openBriefModal($itemId)
    {
        $vendor = $this->resolveVendor();
        $this->selectedItemForBrief = OrderItem::with(['order.user', 'package', 'category'])
            ->where('vendor_id', $vendor?->id)
            ->find($itemId);
    }

    public function closeBriefModal()
    {
        $this->selectedItemForBrief = null;
    }

    protected function resetAlerts()
    {
        $this->successMessage = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        $vendor = $this->resolveVendor();

        $baseQuery = OrderItem::with(['order.user', 'package', 'category', 'payout'])
            ->where('vendor_id', $vendor?->id)
            ->latest();

        $query = clone $baseQuery;
        if ($this->activeFilter !== 'all') {
            $query->where('status', $this->activeFilter);
        }

        $orderItems = $query->get();

        return view('livewire.mitra.incoming-orders', [
            'vendor' => $vendor,
            'orderItems' => $orderItems,
            'countAll' => (clone $baseQuery)->count(),
            'countPending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'countConfirmed' => (clone $baseQuery)->where('status', 'confirmed')->count(),
            'countCompleted' => (clone $baseQuery)->where('status', 'completed')->count(),
            'countRejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ])->layout('components.layouts.mitra', [
            'title' => 'Pesanan Masuk - Mitra Temu Janji'
        ]);
    }
}
