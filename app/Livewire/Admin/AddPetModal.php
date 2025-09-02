<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Http;
use App\Models\Pet;

class AddPetModal extends Component
{
    use WithFileUploads;

    public $show = false;
    public $editingId = null;
    public $pet_image;

    public $form = [
        'pet_name' => '',
        'age' => '',
        'gender' => '',
        'breed' => '',
        'color' => '',
        'type' => '',
        'status' => 'Available',
        'description' => '',
    ];

    public $breeds = [];
    public $loadingBreeds = false;

    protected $listeners = ['open-add-pet' => 'openModal'];

    protected $rules = [
        'form.pet_name' => 'required|string|max:255',
        'form.age' => 'required|integer',
        'form.gender' => 'required|string|max:20',
        'form.breed' => 'required|string|max:255',
        'form.color' => 'required|string|max:255',
        'form.type' => 'required|string|max:50',
        'form.status' => 'required|string|max:50',
        'form.description' => 'nullable|string',
        'pet_image' => 'nullable|image|max:2048',
    ];

    public function openModal($data = null)
    {
        $this->resetValidation();
        $this->reset(['form', 'pet_image', 'breeds', 'loadingBreeds']);
        $this->editingId = $data['id'] ?? null;

        if ($this->editingId) {
            $pet = Pet::findOrFail($this->editingId);
            $this->form = $pet->only(array_keys($this->form));

            if ($this->form['type']) {
                $this->loadBreeds($this->form['type']);
            }
        }

        $this->show = true;
    }

    public function updatedFormType($value)
    {
        $this->form['breed'] = '';
        if ($value) {
            $this->loadBreeds($value);
        } else {
            $this->breeds = [];
        }
    }

    private function loadBreeds($type)
    {
        $this->loadingBreeds = true;
        try {
            $apiUrl = $type === 'dog'
                ? 'https://api.thedogapi.com/v1/breeds'
                : 'https://api.thecatapi.com/v1/breeds';

            $response = Http::get($apiUrl);

            $this->breeds = collect($response->json())
                ->pluck('name')
                ->toArray();
        } catch (\Exception $e) {
            $this->breeds = [];
        } finally {
            $this->loadingBreeds = false;
        }
    }

    public function save()
    {
        $this->validate();

        // Handle image upload
        if ($this->pet_image) {
            $path = $this->pet_image->store('pets', 'public');
            $this->form['pet_image'] = $path;
        }

        if ($this->editingId) {
            $pet = Pet::findOrFail($this->editingId);
            $pet->update($this->form);
        } else {
            Pet::create($this->form);
        }

        $this->dispatch('petUpdated');
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.admin.add-pet-modal');
    }
}
