<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class RegisterForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $password;
    public $password_confirmation;
    public function register() {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
        ]);

        // Sign the new account in straight away and put it on the dashboard for
        // its role, the same landing a login gets. Sending it to the login form
        // made a fresh signup look like it had failed.
        Auth::login($user);
        session()->regenerate();

        return redirect($user->homeRoute());

    }
    public function render()
    {
        return view('livewire.auth.register-form');
    }
}
