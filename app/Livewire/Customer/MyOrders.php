<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyOrders extends Component
{
    public $filterStatus = 'all';
    public $statusMessage = null;
    public $errorMessage = null;

    // Midtrans Sandbox Modal
    public $paymentModalOpen = false;
    public $activeOrder = null;
    public $activePayment = null;
    public $paymentStep = 'pending'; // pending, success, failed

    // Cancel Modal (FR-31)
    public $cancelModalOpen = false;
    public $cancelOrderId = null;
    public $cancellationReason = '';

    // Review Modal (FR-36, BR-11)
    public $reviewModalOpen = false;
    public $reviewOrderItemId = null;
    public $reviewVendorName = '';
    public $reviewRating = 5;
    public $reviewContent = '';

    public function setFilter($status)
    {
        $this->filterStatus = $status;
    }

    public function initiatePayment(int $orderId, string $type, MidtransService $midtrans)
    {
        $this->resetMessages();
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($type === 'dp' && !$order->canPayDp()) {
            $this->errorMessage = 'Pesanan ini tidak lagi dalam status menunggu pembayaran DP atau sudah kedaluwarsa.';
            return;
        }

        if ($type === 'final' && !$order->canPayFinal()) {
            $this->errorMessage = 'Pelunasan hanya tersedia setelah pembayaran DP terverifikasi.';
            return;
        }

        $result = $midtrans->createSnapToken($order, $type);
        $this->activeOrder = $order;
        $this->activePayment = Payment::find($result['payment_id']);
        $this->paymentStep = 'pending';
        $this->paymentModalOpen = true;
    }

    public function simulateWebhookSettlement(MidtransService $midtrans)
    {
        if (!$this->activePayment) {
            return;
        }
        $midtrans->simulateSandboxWebhook($this->activePayment, 'settlement');
        $this->activeOrder = $this->activeOrder?->fresh();
        $this->paymentStep = 'success';
        $this->statusMessage = "Pembayaran #{$this->activeOrder?->order_number} berhasil diverifikasi! Status kini: {$this->activeOrder?->status_label}.";
    }

    public function simulateWebhookFailure(MidtransService $midtrans)
    {
        if (!$this->activePayment) {
            return;
        }
        $midtrans->simulateSandboxWebhook($this->activePayment, 'expire');
        $this->paymentStep = 'failed';
    }

    public function closePaymentModal()
    {
        $this->paymentModalOpen = false;
        $this->activePayment = null;
        $this->activeOrder = null;
    }

    public function openCancelModal(int $orderId)
    {
        $this->resetMessages();
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        if (!$order->canCancel()) {
            $this->errorMessage = 'Pesanan yang sudah lunas, selesai, atau dibatalkan tidak dapat dibatalkan di sini.';
            return;
        }
        $this->cancelOrderId = $order->id;
        $this->cancellationReason = '';
        $this->cancelModalOpen = true;
    }

    public function confirmCancelOrder(OrderService $orderService)
    {
        $this->validate([
            'cancellationReason' => 'required|min:5',
        ], [
            'cancellationReason.required' => 'Alasan pembatalan wajib diisi.',
            'cancellationReason.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($this->cancelOrderId);
        $orderService->cancelOrder($order, $this->cancellationReason);

        $this->cancelModalOpen = false;
        $this->cancelOrderId = null;
        $this->statusMessage = "Pesanan #{$order->order_number} telah dibatalkan. " .
            ($order->fresh()->refund_status === 'pending_manual_refund'
                ? 'Permintaan pengembalian dana (refund manual) telah diteruskan ke Admin.'
                : 'Slot tanggal vendor telah dibuka kembali.');
    }

    public function openReviewModal(int $orderItemId)
    {
        $this->resetMessages();
        $item = OrderItem::with(['order', 'vendor', 'review'])->findOrFail($orderItemId);

        if (!$item->order || $item->order->user_id !== Auth::id()) {
            abort(403);
        }

        // BR-11 & FR-36: Reviews strictly require completed order & non-rejected item & 1 review per item
        if ($item->order->status !== 'completed') {
            $this->errorMessage = 'Ulasan hanya dapat diberikan setelah acara selesai dan pesanan berstatus selesai (BR-11).';
            return;
        }

        if ($item->status === 'rejected' || $item->status === 'cancelled') {
            $this->errorMessage = 'Item pesanan yang dibatalkan/ditolak tidak dapat diulas.';
            return;
        }

        if ($item->review) {
            $this->errorMessage = 'Anda sudah memberikan ulasan untuk layanan ini.';
            return;
        }

        $this->reviewOrderItemId = $item->id;
        $this->reviewVendorName = $item->vendor?->name ?? 'Vendor';
        $this->reviewRating = 5;
        $this->reviewContent = '';
        $this->reviewModalOpen = true;
    }

    public function submitReview()
    {
        $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewContent' => 'required|string|min:10',
        ], [
            'reviewContent.required' => 'Komentar ulasan wajib diisi.',
            'reviewContent.min' => 'Ulasan minimal 10 karakter.',
        ]);

        $item = OrderItem::with(['order', 'vendor', 'review'])->findOrFail($this->reviewOrderItemId);

        if ($item->order->user_id !== Auth::id() || $item->order->status !== 'completed' || $item->review) {
            $this->errorMessage = 'Tidak diizinkan mengulas item ini.';
            $this->reviewModalOpen = false;
            return;
        }

        Review::create([
            'vendor_id' => $item->vendor_id,
            'order_item_id' => $item->id,
            'user_id' => Auth::id(),
            'author_name' => Auth::user()->name,
            'couple_names' => $item->order->couple_name,
            'role_label' => 'Acara: ' . $item->order->event_date->format('F Y') . ' • ' . $item->order->event_location,
            'rating' => (float) $this->reviewRating,
            'content' => $this->reviewContent,
            'date_formatted' => $item->order->event_date->format('F Y'),
        ]);

        $item->vendor?->recalculateRating();

        $this->reviewModalOpen = false;
        $this->reviewOrderItemId = null;
        $this->statusMessage = "Terima kasih! Ulasan terverifikasi Anda untuk {$this->reviewVendorName} telah dipublikasikan.";
    }

    protected function resetMessages()
    {
        $this->statusMessage = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        $query = Order::where('user_id', Auth::id())
            ->with(['items.vendor', 'items.package', 'items.category', 'items.review', 'payments'])
            ->latest();

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        $orders = $query->get();

        return view('livewire.customer.my-orders', [
            'orders' => $orders,
        ])->layout('components.layouts.app', [
            'title' => 'Pesanan Saya - Temu Janji'
        ]);
    }
}
