<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pet;

class PetTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'newest'; // 👈 default sort option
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

    public function updatedSortBy()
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
            $query->where(function($q) {
                $q->where('pet_name', 'like', "%{$this->search}%")
                  ->orWhere('breed', 'like', "%{$this->search}%")
                  ->orWhere('type', 'like', "%{$this->search}%")
                  ->orWhere('color', 'like', "%{$this->search}%");
            });
        })
        ->when($this->sortBy, function ($query) {
            switch ($this->sortBy) {
                case 'name_asc':
                    $query->orderBy('pet_name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('pet_name', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        })
        ->paginate(5);

    return view('livewire.admin.pet-table', [
        'pets' => $pets,
    ])->layout('admin.layout');
}

}
