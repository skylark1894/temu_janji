<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Payout;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TransactionAndPayoutManager extends Component
{
    public $activeTab = 'payouts'; // payouts, transactions
    public $dateFrom = '';
    public $dateTo = '';
    public $statusFilter = 'all';

    // Record Manual Payout Modal (FR-35)
    public $payingPayoutId = null;
    public $transferReference = '';
    public $payoutNotes = '';

    // Record Manual Refund Modal (FR-31)
    public $refundOrderId = null;
    public $refundNotes = '';

    public $successMessage = null;

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->statusFilter = 'all';
    }

    public function openMarkPaidModal(int $payoutId)
    {
        $this->payingPayoutId = $payoutId;
        $this->transferReference = 'TRF-' . date('Ymd') . '-' . rand(100, 999);
        $this->payoutNotes = 'Transfer payout vendor telah diselesaikan oleh Admin.';
    }

    public function markPayoutPaid(NotificationService $notifications)
    {
        $this->validate([
            'transferReference' => 'required|string|min:4',
        ], [
            'transferReference.required' => 'Nomor referensi transfer bank wajib diisi.',
        ]);

        $payout = Payout::with(['vendor.user', 'orderItem.order'])->findOrFail($this->payingPayoutId);
        $payout->update([
            'status' => 'paid',
            'paid_at' => now(),
            'transfer_reference' => $this->transferReference,
            'paid_by' => Auth::id(),
            'notes' => $this->payoutNotes,
        ]);

        $notifications->notifyVendor(
            $payout->vendor,
            'payout_paid',
            "Pencairan Dana {$payout->formatted_net} Dibayar",
            "Admin telah mencatat transfer payout ke rekening Anda (Ref: {$this->transferReference}).",
            '/mitra/pendapatan'
        );

        $this->payingPayoutId = null;
        $this->successMessage = "Payout #{$payout->id} untuk {$payout->vendor?->name} ditandai Dibayar (Ref: {$this->transferReference}).";
    }

    public function openRefundModal(int $orderId)
    {
        $this->refundOrderId = $orderId;
        $this->refundNotes = 'Dana dikembalikan manual ke rekening pemesan sesuai kebijakan pembatalan.';
    }

    public function markRefundCompleted(NotificationService $notifications)
    {
        $this->validate([
            'refundNotes' => 'required|min:5',
        ]);

        $order = Order::with('user')->findOrFail($this->refundOrderId);
        $order->update([
            'refund_status' => 'refunded',
            'refund_notes' => $this->refundNotes,
        ]);

        if ($order->user) {
            $notifications->notify(
                $order->user,
                'order_refunded',
                "Refund Pesanan #{$order->order_number} Selesai",
                $this->refundNotes,
                '/pesanan-saya'
            );
        }

        $this->refundOrderId = null;
        $this->successMessage = "Refund manual untuk pesanan #{$order->order_number} telah dicatat selesai.";
    }

    /**
     * FR-40: Export filtered platform transactions & commission report to CSV.
     */
    public function exportCsv()
    {
        $query = Order::with(['items.payout'])->latest();

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $orders = $query->get();
        $filename = 'laporan-transaksi-temujanji-' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order Number', 'Tanggal Buat', 'Pasangan', 'Tanggal Acara', 'Status', 'Total Tagihan', 'DP', 'Komisi Platform', 'Payout Bersih Vendor', 'Status Refund']);
            foreach ($orders as $order) {
                $commission = $order->items->sum(fn ($i) => $i->payout && $i->payout->status !== 'cancelled' ? $i->payout->commission_amount : 0);
                $netPayout = $order->items->sum(fn ($i) => $i->payout && $i->payout->status !== 'cancelled' ? $i->payout->net_amount : 0);
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at?->format('Y-m-d H:i'),
                    $order->couple_name,
                    $order->event_date?->format('Y-m-d'),
                    $order->status,
                    $order->total_amount,
                    $order->dp_amount,
                    $commission,
                    $netPayout,
                    $order->refund_status ?? '-',
                ]);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function render()
    {
        $payoutQuery = Payout::with(['vendor', 'orderItem.order', 'paidByAdmin'])->latest();
        if ($this->statusFilter !== 'all' && $this->activeTab === 'payouts') {
            $payoutQuery->where('status', $this->statusFilter);
        }

        $orderQuery = Order::with(['items.vendor', 'items.payout'])->latest();
        if ($this->dateFrom) {
            $orderQuery->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $orderQuery->whereDate('created_at', '<=', $this->dateTo);
        }
        if ($this->statusFilter !== 'all' && $this->activeTab === 'transactions') {
            $orderQuery->where('status', $this->statusFilter);
        }

        return view('livewire.admin.transaction-and-payout-manager', [
            'payouts' => $payoutQuery->get(),
            'orders' => $orderQuery->get(),
        ])->layout('components.layouts.admin', [
            'title' => 'Transaksi, Refund & Payout - Admin Temu Janji'
        ]);
    }
}
