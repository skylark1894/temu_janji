<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Component;

class ForgotPassword extends Component
{
    public $email = '';
    public $statusMessage = null;
    public $errorMessage = null;
    public $sandboxResetUrl = null;

    protected $rules = [
        'email' => 'required|email',
    ];

    protected $messages = [
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
    ];

    public function sendResetLink()
    {
        $this->validate();
        $this->statusMessage = null;
        $this->errorMessage = null;
        $this->sandboxResetUrl = null;

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->errorMessage = 'Kami tidak menemukan akun dengan alamat email tersebut.';
            return;
        }

        // Send standard Laravel reset link & provide sandbox preview link if mail driver is log/array
        $token = Password::broker()->createToken($user);

        if (in_array(config('mail.default'), ['log', 'array'])) {
            $this->sandboxResetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
        } else {
            $user->sendPasswordResetNotification($token);
        }

        $this->statusMessage = 'Tautan atur ulang kata sandi telah dibuat (berlaku 60 menit).';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')
            ->layout('components.layouts.app', [
                'title' => 'Lupa Kata Sandi - Temu Janji'
            ]);
    }
}
