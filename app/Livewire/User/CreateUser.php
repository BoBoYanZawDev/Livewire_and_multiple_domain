<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class CreateUser extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public function save()
    {
         $this->validate([
              'name' => 'required|string|max:255',
              'email' => 'required|email|unique:users,email',
              'password' => 'required|string|min:8|confirmed',
         ]);
       $user = new User();
       $user->name = $this->name;
       $user->email = $this->email;
       $user->password = bcrypt($this->password);
       $user->save();
       session()->flash('message', 'User created successfully.');
       return redirect()->route('users.index');
    }
    public function render()
    {
        return view('livewire.user.create-user');
    }
}
