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
            return $this->redirectByRole(Auth::user());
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
            return $this->redirectByRole($user);
        }

        $this->errorMessage = "Akun demo untuk peran {$role} tidak ditemukan.";
    }

    protected function redirectByRole(User $user)
    {
        if ($user->isAdmin()) {
            $intended = session()->get('url.intended');
            if ($intended && str_contains($intended, '/admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            session()->forget('url.intended');
            return redirect()->route('admin.dashboard');
        }

        if ($user->isVendor()) {
            $intended = session()->get('url.intended');
            if ($intended && str_contains($intended, '/admin')) {
                session()->forget('url.intended');
            }
            return redirect()->intended(route('mitra.dashboard'));
        }

        // Customer: clear any /mitra or /admin intended URLs so they never hit forbidden loops
        $intended = session()->get('url.intended');
        if ($intended && (str_contains($intended, '/mitra') || str_contains($intended, '/admin'))) {
            session()->forget('url.intended');
            return redirect()->route('home');
        }

        return redirect()->intended(route('home'));
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app', [
                'title' => 'Masuk Akun - Temu Janji'
            ]);
    }
}
