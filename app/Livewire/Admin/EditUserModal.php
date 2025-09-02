<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;

class EditUserModal extends Component
{
    public $showModal = false;

    // Instead of $user = model, use a form array
    public $form = [
        'id'        => null,
        'first_name'=> '',
        'last_name' => '',
        'email'     => '',
        'phone'     => '',
        'role'      => '',
        'region'    => '',
        'city'      => '',
        'barangay'  => '',
    ];

    #[On('openUserEdit')]
    public function openModal($id)
    {
        $user = User::find($id);

        if (! $user) {
            session()->flash('error', 'User not found.');
            return;
        }

        $this->form = $user->toArray();   // 👈 convert to array para gumana sa wire:model
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset('showModal');
    }

    public function save()
    {
        $validated = $this->validate([
            'form.first_name' => 'required|string|max:255',
            'form.last_name'  => 'required|string|max:255',
            'form.email'      => 'required|email|max:255|unique:users,email,' . $this->form['id'],
            'form.phone'      => 'nullable|string|max:20',
            'form.role'       => 'required|string|max:50',
            'form.region'     => 'nullable|string|max:100',
            'form.city'       => 'nullable|string|max:100',
            'form.barangay'   => 'nullable|string|max:100',
        ]);

        User::findOrFail($this->form['id'])->update($validated['form']);

        $this->showModal = false;
        $this->dispatch('userUpdated'); // refresh parent
        session()->flash('success', 'User updated successfully!');
    }

    public function render()
    {
        return view('livewire.admin.edit-user-modal');
    }
}
