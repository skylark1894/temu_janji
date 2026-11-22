<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    /**
     * Create order + order items locking vendor commission_rate snapshot at creation (FR-24, BR-06, BR-07, BM Sec 4.1).
     */
    public function createOrder(array $data, array $items): Order
    {
        return DB::transaction(function () use ($data, $items) {
            $orderNumber = 'TJ-' . date('Ymd') . '-' . rand(1000, 9999);
            $packagePrice = (int) ($data['package_price'] ?? 0);
            $discount = (int) ($data['discount'] ?? 0);
            $serviceFee = 0; // Business Model Sec 2: Customer never charged fee
            $totalAmount = max(0, $packagePrice - $discount);
            $dpAmount = (int) round($totalAmount * 0.30); // BR-06: 30% DP
            $remainingAmount = $totalAmount - $dpAmount;

            $eventDate = Carbon::parse($data['event_date']);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $data['user_id'] ?? null,
                'groom_name' => $data['groom_name'],
                'bride_name' => $data['bride_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'event_date' => $eventDate->toDateString(),
                'event_location' => $data['event_location'],
                'guest_count' => (int) ($data['guest_count'] ?? 300),
                'vendor_id' => $data['vendor_id'] ?? null,
                'service_package_id' => $data['service_package_id'] ?? null,
                'custom_bundle' => $data['custom_bundle'] ?? null,
                'package_price' => $packagePrice,
                'discount' => $discount,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'dp_amount' => $dpAmount,
                'remaining_amount' => $remainingAmount,
                'payment_method' => $data['payment_method'] ?? 'midtrans',
                'status' => 'pending',
                'expires_at' => now()->addHours(24), // BR-07: 24-hour payment window
                'final_payment_due_at' => $eventDate->copy()->subDays(7)->toDateString(), // BR-06: H-7
                'notes' => $data['notes'] ?? null,
            ]);

            $notifiedVendorIds = [];

            foreach ($items as $itemData) {
                $vendor = Vendor::find($itemData['vendor_id']);
                $lockedCommission = $vendor ? $vendor->effectiveCommissionRate() : 10.0;

                OrderItem::create([
                    'order_id' => $order->id,
                    'vendor_id' => $itemData['vendor_id'],
                    'service_package_id' => $itemData['service_package_id'],
                    'category_id' => $itemData['category_id'] ?? null,
                    'price' => (int) $itemData['price'],
                    'commission_rate' => $lockedCommission, // Snapshot locked at creation
                    'status' => 'pending',
                ]);

                if ($vendor && !in_array($vendor->id, $notifiedVendorIds)) {
                    $notifiedVendorIds[] = $vendor->id;
                    $this->notifications->notifyVendor(
                        $vendor,
                        'order_new',
                        "Pesanan Baru #{$orderNumber}",
                        "Pasangan {$order->couple_name} memesan layanan untuk tanggal {$eventDate->format('d M Y')}.",
                        route('mitra.pesanan')
                    );
                }
            }

            if ($order->user) {
                $this->notifications->notify(
                    $order->user,
                    'order_created',
                    "Pesanan #{$orderNumber} Dibuat",
                    "Silakan selesaikan pembayaran DP Rp " . number_format($dpAmount, 0, ',', '.') . " dalam 24 jam.",
                    route('customer.orders')
                );
            }

            return $order->fresh('items');
        });
    }

    /**
     * FR-29: Vendor accepts order item.
     */
    public function confirmOrderItem(OrderItem $item): void
    {
        $item->update([
            'status' => 'confirmed',
            'rejection_reason' => null,
        ]);

        $order = $item->order;
        if ($order && $order->user) {
            $this->notifications->notify(
                $order->user,
                'order_item_confirmed',
                "Layanan Dikonfirmasi ({$item->vendor?->name})",
                "{$item->vendor?->name} mengonfirmasi pesanan #{$order->order_number}.",
                route('customer.orders')
            );
        }
    }

    /**
     * FR-29 & BR-09: Vendor rejects item with reason -> unlocks availability, cancels payout, notifies customer & admin.
     */
    public function rejectOrderItem(OrderItem $item, string $reason): void
    {
        $item->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        $order = $item->order;
        if ($order) {
            $slot = VendorAvailability::where('vendor_id', $item->vendor_id)
                ->where('date', $order->event_date->toDateString())
                ->first();

            if ($slot && str_contains((string) $slot->notes, $order->order_number)) {
                $slot->update([
                    'status' => 'available',
                    'notes' => 'Dibebaskan karena penolakan item ' . $order->order_number,
                ]);
            }
        }

        if ($item->payout && $item->payout->status !== 'paid') {
            $item->payout->update([
                'status' => 'cancelled',
                'notes' => 'Item ditolak vendor: ' . $reason,
            ]);
        }

        if ($order && $order->user) {
            $this->notifications->notify(
                $order->user,
                'order_item_rejected',
                "Vendor Menolak Item (#{$order->order_number})",
                "{$item->vendor?->name} menolak layanan: \"{$reason}\". Admin siap membantu penggantian vendor tanpa kehilangan DP Anda.",
                route('customer.orders')
            );
        }

        if ($order) {
            $this->notifications->notifyAdmins(
                'order_item_rejected',
                "Penolakan Vendor pada #{$order->order_number}",
                "{$item->vendor?->name} menolak item. Penyesuaian penggantian layanan perlu ditangani (BR-09).",
                route('admin.transactions')
            );
        }
    }

    /**
     * Mark item completed after order is fully paid -> auto completes order when all non-rejected items are done.
     */
    public function completeOrderItem(OrderItem $item): bool
    {
        $order = $item->order;
        if (!$order || !in_array($order->status, ['fully_paid', 'completed'])) {
            return false;
        }

        $item->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $remainingPending = $order->items()
            ->whereNotIn('status', ['completed', 'rejected', 'cancelled'])
            ->count();

        if ($remainingPending === 0) {
            $order->update(['status' => 'completed']);

            if ($order->user) {
                $this->notifications->notify(
                    $order->user,
                    'order_completed',
                    "Acara Selesai (#{$order->order_number})",
                    "Seluruh layanan telah selesai! Anda kini dapat memberikan rating dan ulasan terverifikasi.",
                    route('customer.orders')
                );
            }
        }

        return true;
    }

    /**
     * FR-31 & Business Model Sec 4.1: Customer cancels order -> unlocks slots, voids pending payouts, notifies vendor & admin.
     */
    public function cancelOrder(Order $order, string $reason): void
    {
        $wasPaid = in_array($order->status, ['dp_paid', 'fully_paid', 'confirmed']);

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
            'refund_status' => $wasPaid ? 'pending_manual_refund' : 'not_required',
        ]);

        $order->items()
            ->whereNotIn('status', ['completed', 'rejected'])
            ->update(['status' => 'cancelled']);

        // Release slots locked by this order
        $eventDate = $order->event_date->toDateString();
        $vendorIds = $order->items->pluck('vendor_id')->push($order->vendor_id)->filter()->unique();

        foreach ($vendorIds as $vid) {
            $slot = VendorAvailability::where('vendor_id', $vid)
                ->where('date', $eventDate)
                ->first();
            if ($slot && ($slot->status === 'booked') && str_contains((string) $slot->notes, $order->order_number)) {
                $slot->update([
                    'status' => 'available',
                    'notes' => 'Dibebaskan akibat pembatalan ' . $order->order_number,
                ]);
            }
        }

        // Cancel unpaid commission payouts
        $itemIds = $order->items->pluck('id');
        Payout::whereIn('order_item_id', $itemIds)
            ->where('status', '!=', 'paid')
            ->update([
                'status' => 'cancelled',
                'notes' => 'Dibatalkan karena pembatalan pesanan #' . $order->order_number,
            ]);

        foreach ($order->items as $item) {
            if ($item->vendor) {
                $this->notifications->notifyVendor(
                    $item->vendor,
                    'order_cancelled',
                    "Pesanan #{$order->order_number} Dibatalkan",
                    "Calon pengantin membatalkan pesanan: \"{$reason}\". Slot tanggal telah dibuka kembali.",
                    route('mitra.pesanan')
                );
            }
        }

        $this->notifications->notifyAdmins(
            'order_cancelled',
            "Pesanan #{$order->order_number} Dibatalkan",
            $wasPaid
                ? "Pesanan yang sudah dibayar dibatalkan. Refund manual perlu diproses oleh Admin."
                : "Pesanan dibatalkan sebelum pembayaran.",
            route('admin.transactions')
        );
    }

    /**
     * BR-07: Expire unpaid pending orders past 24-hour window.
     */
    public function expireUnpaidOrders(): int
    {
        $expiredOrders = Order::with('user')
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->where('expires_at', '<', now())
                  ->orWhere(function ($q2) {
                      $q2->whereNull('expires_at')
                         ->where('created_at', '<', now()->subHours(24));
                  });
            })
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            $order->update(['status' => 'expired']);
            $order->payments()->where('status', 'pending')->update(['status' => 'expired']);

            if ($order->user) {
                $this->notifications->notify(
                    $order->user,
                    'order_expired',
                    "Pesanan #{$order->order_number} Kedaluwarsa",
                    "Batas waktu pembayaran 24 jam telah berakhir tanpa pembayaran DP.",
                    route('customer.orders')
                );
            }

            $count++;
        }

        return $count;
    }
}
