<?php

namespace App\Livewire\Auth;

use App\Models\Category;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $role = 'customer'; // customer or vendor
    public $vendorName = '';
    public $categoryId = null;
    public $city = 'Jakarta Selatan';
    public $description = '';
    public $documentNotes = '';
    public $password = '';
    public $password_confirmation = '';
    public $terms = false;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|min:10|max:20',
            'role' => 'required|in:customer,vendor',
            'password' => 'required|min:6|confirmed',
            'terms' => 'accepted',
        ];

        if ($this->role === 'vendor') {
            $rules['vendorName'] = 'required|string|max:255';
            $rules['city'] = 'required|string|max:255';
            $rules['description'] = 'required|string|min:10';
            $rules['documentNotes'] = 'required|string|min:5';
        }

        return $rules;
    }

    protected $messages = [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk.',
        'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        'terms.accepted' => 'Anda harus menyetujui syarat & ketentuan layanan.',
        'vendorName.required' => 'Nama brand atau studio vendor wajib diisi.',
        'description.required' => 'Deskripsi singkat usaha wajib diisi.',
        'description.min' => 'Deskripsi usaha minimal 10 karakter.',
        'documentNotes.required' => 'Nomor NIB / tautan portofolio / dokumen pendukung wajib diisi untuk verifikasi.',
    ];

    public function register(NotificationService $notifications)
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'password' => Hash::make($this->password),
        ]);

        if ($this->role === 'vendor') {
            $cat = ($this->categoryId ? Category::find($this->categoryId) : null) ?? Category::first();
            $freePlan = SubscriptionPlan::where('slug', 'free')->first();

            $vendor = Vendor::create([
                'user_id' => $user->id,
                'category_id' => $cat?->id,
                'name' => $this->vendorName,
                'slug' => Str::slug($this->vendorName) . '-' . rand(100, 999),
                'category' => $cat?->name ?? 'Layanan Pernikahan',
                'city' => $this->city,
                'description' => $this->description,
                'document_notes' => $this->documentNotes,
                'starting_price' => 15000000,
                'rating' => 5.0,
                'reviews_count' => 0,
                'status' => 'pending', // FR-05: Initial status pending verification by Admin
                'commission_rate' => $freePlan?->commission_rate ?? 10.00,
                'image_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
            ]);

            if ($freePlan) {
                VendorSubscription::create([
                    'vendor_id' => $vendor->id,
                    'subscription_plan_id' => $freePlan->id,
                    'billing_cycle' => 'monthly',
                    'start_date' => now()->toDateString(),
                    'end_date' => null,
                    'status' => 'active',
                    'price_paid' => 0,
                ]);
            }

            // FR-05 & FR-37: Notify Admins about pending vendor queue
            $notifications->notifyAdmins(
                'vendor_pending',
                "Pendaftaran Vendor Baru: {$vendor->name}",
                "Vendor {$vendor->name} ({$vendor->city}) menunggu verifikasi dokumen & persetujuan Anda.",
                '/admin/vendor'
            );
        }

        Auth::login($user);
        session()->regenerate();

        if ($user->isVendor()) {
            return redirect()->route('mitra.dashboard');
        }

        return redirect()->route('home');
    }

    public function render()
    {
        $categories = Category::all();

        return view('livewire.auth.register', [
            'categories' => $categories,
        ])->layout('components.layouts.app', [
            'title' => 'Daftar Akun Baru - Temu Janji'
        ]);
    }
}
