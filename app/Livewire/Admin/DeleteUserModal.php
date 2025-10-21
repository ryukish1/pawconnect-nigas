<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;

class DeleteUserModal extends Component
{
    public $showModal = false;
    public $userId = null;
    public $userName = '';

    #[On('openUserDelete')]
    public function openModal($id)
    {
        $user = User::find($id);

        if (!$user) {
            session()->flash('error', 'User not found.');
            return;
        }

        $this->userId = $id;
        $this->userName = $user->first_name . ' ' . $user->last_name;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['showModal', 'userId', 'userName']);
    }

    public function confirmDelete()
    {
        if ($this->userId) {
            User::findOrFail($this->userId)->delete();
            $this->showModal = false;
            $this->dispatch('userUpdated');
            session()->flash('success', 'User deleted successfully!');
            $this->reset(['userId', 'userName']);
        }
    }

    public function render()
    {
        return view('livewire.admin.delete-user-modal');
    }
}
