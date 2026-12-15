<?php

namespace App\Livewire\Users\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Index extends Component
{
    public $user;
    public $name;
    public $phone;
    public $email;
    public $old_password;
    public $new_password;
    public $confirm_password;

    public function mount() {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->phone = $this->user->phone;
        $this->email = $this->user->email;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user->id)],
            'old_password' => 'required',
        ];

        if ($this->new_password) {
            $rules = array_merge($rules, [
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password',
            ]);
        }

        $this->validate($rules);

        if (!Hash::check($this->old_password, $this->user->password)) {
            $this->addError('current_password', 'Password not correct');
            return;
        }

        $this->user->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'password' => $this->new_password
                ? Hash::make($this->new_password)
                : $this->user->password,
        ]);

        session()->flash('success', 'Edit infromation is successifly');
        $this->reset(['old_password', 'new_password', 'confirm_password']);
    }
    public function render()
    {
        return view('livewire.users.dashboard.index')->layout('layouts.user');
    }
}
