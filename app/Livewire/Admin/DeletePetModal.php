<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pet;

class DeletePetModal extends Component
{
    public $showModal = false;
    public $petId = null;
    public $petName = '';

    #[On('openPetDelete')]
    public function openModal($id)
    {
        $pet = Pet::find($id);

        if (!$pet) {
            session()->flash('error', 'Pet not found.');
            return;
        }

        $this->petId = $id;
        $this->petName = $pet->pet_name;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['showModal', 'petId', 'petName']);
    }

    public function confirmDelete()
    {
        if ($this->petId) {
            Pet::findOrFail($this->petId)->delete();
            $this->showModal = false;
            $this->dispatch('petUpdated');
            session()->flash('success', 'Pet deleted successfully!');
            $this->reset(['petId', 'petName']);
        }
    }

    public function render()
    {
        return view('livewire.admin.delete-pet-modal');
    }
}
