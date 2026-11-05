<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;
    public $errorMessage = null;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    protected $messages = [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
    ];

    public function authenticate()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            $user = Auth::user();
            if ($user->isVendor()) {
                return redirect()->intended(route('mitra.dashboard'));
            }

            // If user is a customer, prevent redirecting back to /mitra if that was the intended URL
            $intended = session()->get('url.intended');
            if ($intended && str_contains($intended, '/mitra')) {
                session()->forget('url.intended');
                return redirect()->route('home');
            }

            return redirect()->intended(route('home'));
        }

        $this->errorMessage = 'Email atau kata sandi yang Anda masukkan tidak sesuai.';
    }

    public function quickLogin($role)
    {
        $email = match ($role) {
            'vendor' => 'vendor.harmoni@temujanji.com',
            'customer' => 'customer@temujanji.com',
            'admin' => 'admin@temujanji.com',
            default => 'customer@temujanji.com',
        };

        $user = User::where('email', $email)->first();
        if ($user) {
            Auth::login($user, true);
            session()->regenerate();

            if ($user->isVendor()) {
                return redirect()->intended(route('mitra.dashboard'));
            }

            $intended = session()->get('url.intended');
            if ($intended && str_contains($intended, '/mitra')) {
                session()->forget('url.intended');
                return redirect()->route('home');
            }

            return redirect()->intended(route('home'));
        }

        $this->errorMessage = "Akun demo untuk peran {$role} tidak ditemukan.";
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app', [
                'title' => 'Masuk Akun - Temu Janji'
            ]);
    }
}

