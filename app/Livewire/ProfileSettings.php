<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ProfileSettings extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';

    public $currentPassword = '';
    public $newPassword = '';
    public $newPassword_confirmation = '';

    public $profileMessage = null;
    public $passwordMessage = null;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    public function updateProfile()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:25',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        $this->profileMessage = 'Informasi profil akun berhasil diperbarui.';
    }

    public function updatePassword()
    {
        $user = Auth::user();

        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6|confirmed',
        ], [
            'currentPassword.required' => 'Kata sandi saat ini wajib diisi.',
            'newPassword.required' => 'Kata sandi baru wajib diisi.',
            'newPassword.min' => 'Kata sandi baru minimal 6 karakter.',
            'newPassword.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Kata sandi saat ini tidak sesuai.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->passwordMessage = 'Kata sandi berhasil diperbarui.';
    }

    public function render()
    {
        $layout = match (Auth::user()->role) {
            'vendor' => 'components.layouts.mitra',
            'admin' => 'components.layouts.admin',
            default => 'components.layouts.app',
        };

        // Fallback to app layout if admin layout not yet created
        if ($layout === 'components.layouts.admin' && !view()->exists($layout)) {
            $layout = 'components.layouts.app';
        }

        return view('livewire.profile-settings')
            ->layout($layout, [
                'title' => 'Pengaturan Profil Akun - Temu Janji'
            ]);
    }
}
