<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class UserTable extends Component
{
    #[\Livewire\Attributes\On('userUpdated')]
    public function refreshUsers()
    {
        // refresh the component
        $this->dispatch('$refresh');
    }

    public function edit($id)
    {
        // dispatch event instead of emit
        $this->dispatch('openUserEdit', id: $id);
    }

    public function render()
    {
        return view('livewire.admin.user-table', [
            'users' => User::all(),
        ])->layout('admin.layout');
    }
}
