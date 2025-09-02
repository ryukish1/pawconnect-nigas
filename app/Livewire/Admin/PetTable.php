<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pet;

class PetTable extends Component
{
    use WithPagination;

    public $search = '';
    public $searchBy = 'pet_name';
    public $showModal = false;
    public $editingId = null;

    public $form = [
        'pet_name' => '',
        'age' => '',
        'gender' => '',
        'breed' => '',
        'color' => '',
        'pet_image' => '',
        'status' => '',
        'type' => '',
        'description' => '',
    ];

    protected $rules = [
        'form.pet_name' => 'required|string|max:255',
        'form.age' => 'nullable|integer',
        'form.gender' => 'nullable|string|max:20',
        'form.breed' => 'nullable|string|max:255',
        'form.color' => 'nullable|string|max:255',
        'form.pet_image' => 'nullable|string',
        'form.status' => 'nullable|string|max:50',
        'form.type' => 'required|string|max:50',
        'form.description' => 'nullable|string',
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSearchBy()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $pet = Pet::findOrFail($id);
            $this->form = $pet->only(array_keys($this->form));
        } else {
            $this->reset('form');
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $pet = Pet::findOrFail($this->editingId);
            $pet->update($this->form);
        } else {
            Pet::create($this->form);
        }

        $this->dispatch('petUpdated');
        $this->closeModal();
    }

    public function delete($id)
    {
        Pet::findOrFail($id)->delete();
    }

    public function render()
{
    $pets = Pet::query()
        ->when($this->search, function ($query) {
            switch ($this->searchBy) {
                case 'breed':
                    $query->where('breed', 'like', "%{$this->search}%");
                    break;
                case 'type':
                    $query->where('type', 'like', "%{$this->search}%");
                    break;
                default:
                    $query->where('pet_name', 'like', "%{$this->search}%");
                    break;
            }
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('livewire.admin.pet-table', [
        'pets' => $pets,
    ])->layout('admin.layout');
}

}
