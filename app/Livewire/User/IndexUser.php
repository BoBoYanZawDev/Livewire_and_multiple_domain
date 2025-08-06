<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class IndexUser extends Component
{
    use WithPagination;
    #[Url]
    public $search = '';

    public $userId;
    public $name;
    public $email;

    public function mount()
    {
        $this->search = request()->query('search', '');
    }

    public $newName, $newEmail ,$passwrod;

public function createUser()
{
    $this->validate([
        'newName' => 'required|min:3',
        'newEmail' => 'required|email|unique:users,email',
    ]);

    User::create([
        'name' => $this->newName,
        'email' => $this->newEmail,
        'password' => $this->passwrod,
    ]);

    session()->flash('success', 'User added successfully.');

    // Reset form fields
    $this->reset(['newName', 'newEmail']);
    // Close modal
    $this->dispatch('close-add-modal');
}


    public function updatingSearch()
    {
        $this->resetPage();
    }
     public function editUser($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
        ]);

        $user = User::findOrFail($this->userId);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('success', 'User updated successfully.');
        $this->reset(['userId', 'name', 'email']);
        $this->dispatch('close-modal'); // for JS to close modal
    }
    public function render()
    {
        $users = User::orderBy('created_at', 'desc')->where('name','LIKE','%'.$this->search.'%')->paginate(10);
        return view('livewire.user.index-user',[
            'users' => $users,
        ]);
    }
}
