<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;


class EditUserModal extends Component
{
    public $user;
    public $showModal = false;

    #[On('openUserEdit')]
public function openModal($id)
{
    $this->user = User::find($id);

    if (! $this->user) {
        session()->flash('error', 'User not found.');
        return;
    }

    $this->showModal = true;
}


    public function closeModal()
    {
        $this->showModal = false;
    }

    public function save()
{
    $validated = $this->validate([
        'user.first_name' => 'required|string|max:255',
        'user.last_name'  => 'required|string|max:255',
        'user.email'      => 'required|email|max:255|unique:users,email,' . $this->user->id,
        'user.phone'      => 'nullable|string|max:20',
        'user.role'       => 'required|string|max:50',
        'user.region'     => 'nullable|string|max:100',
        'user.city'       => 'nullable|string|max:100',
        'user.barangay'   => 'nullable|string|max:100',
    ]);

    $this->user->update($validated['user']);

    $this->showModal = false;

    // Tell UserTable to refresh
    $this->dispatch('userUpdated');

    session()->flash('success', 'User updated successfully!');
}


    public function render()
    {
        return view('livewire.admin.edit-user-modal');
    }
}
