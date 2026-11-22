<?php

namespace App\Livewire\Admin;

use App\Models\Vendor;
use App\Services\NotificationService;
use Livewire\Component;

class VendorVerification extends Component
{
    public $statusFilter = 'all';
    public $search = '';
    public $rejectVendorId = null;
    public $rejectionReason = '';
    public $successMessage = null;

    public function approveVendor(int $vendorId, NotificationService $notifications)
    {
        $vendor = Vendor::with('user')->findOrFail($vendorId);
        $vendor->update([
            'status' => 'active',
            'rejection_reason' => null,
        ]);

        $notifications->notifyVendor(
            $vendor,
            'vendor_approved',
            'Selamat! Akun Vendor Anda Disetujui',
            "Toko {$vendor->name} kini aktif di katalog publik Temu Janji.",
            '/mitra'
        );

        $this->successMessage = "Vendor \"{$vendor->name}\" berhasil disetujui dan kini aktif di katalog publik (FR-06).";
    }

    public function suspendVendor(int $vendorId, NotificationService $notifications)
    {
        $vendor = Vendor::with('user')->findOrFail($vendorId);
        $vendor->update([
            'status' => 'suspended',
            'rejection_reason' => 'Ditangguhkan sementara oleh Admin Platform.',
        ]);

        $notifications->notifyVendor(
            $vendor,
            'vendor_suspended',
            'Akun Vendor Ditangguhkan',
            "Etalase {$vendor->name} sementara ditangguhkan oleh Admin. Silakan hubungi tim operasional.",
            '/mitra'
        );

        $this->successMessage = "Vendor \"{$vendor->name}\" ditangguhkan dan disembunyikan dari katalog publik.";
    }

    public function openRejectModal(int $vendorId)
    {
        $this->rejectVendorId = $vendorId;
        $this->rejectionReason = '';
    }

    public function rejectVendor(NotificationService $notifications)
    {
        $this->validate([
            'rejectionReason' => 'required|min:5',
        ], [
            'rejectionReason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $vendor = Vendor::with('user')->findOrFail($this->rejectVendorId);
        $vendor->update([
            'status' => 'rejected',
            'rejection_reason' => $this->rejectionReason,
        ]);

        $notifications->notifyVendor(
            $vendor,
            'vendor_rejected',
            'Verifikasi Vendor Ditolak',
            "Permohonan verifikasi {$vendor->name} ditolak: \"{$this->rejectionReason}\".",
            '/mitra/profil'
        );

        $this->rejectVendorId = null;
        $this->rejectionReason = '';
        $this->successMessage = "Vendor \"{$vendor->name}\" ditolak.";
    }

    public function render()
    {
        $query = Vendor::with(['user', 'categoryRef', 'activeSubscription.plan'])->latest();

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->search) {
            $s = '%' . $this->search . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $s)->orWhere('city', 'like', $s));
        }

        return view('livewire.admin.vendor-verification', [
            'vendors' => $query->get(),
        ])->layout('components.layouts.admin', [
            'title' => 'Verifikasi & Manajemen Vendor - Admin Temu Janji'
        ]);
    }
}
