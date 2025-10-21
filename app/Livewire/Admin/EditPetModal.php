<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Pet;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class EditPetModal extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $petId;

    public $form = [
        'pet_name'    => '',
        'age'         => '',
        'gender'      => '',
        'breed'       => '',
        'color'       => '',
        'pet_image'   => '',
        'status'      => '',
        'type'        => '',
        'description' => '',
    ];

    public $image; // holds new uploaded file
    public $breeds = [];
    public $loadingBreeds = false;

    protected $rules = [
        'form.pet_name'    => 'required|string|max:255',
        'form.age'         => 'nullable|integer',
        'form.gender'      => 'nullable|string|max:20',
        'form.breed'       => 'nullable|string|max:255',
        'form.color'       => 'nullable|string|max:255',
        'form.status'      => 'nullable|string|max:50',
        'form.type'        => 'required|string|max:50',
        'form.description' => 'nullable|string',
        'image'            => 'nullable|image|max:2048', // 2MB max
    ];

    protected $listeners = ['open-edit-pet' => 'open'];

    public function open($id)
    {
        $this->resetValidation();
        $this->reset(['image', 'breeds', 'loadingBreeds']); // reset upload field
        $this->petId = $id;

        $pet = Pet::findOrFail($id);
        $this->form = $pet->only(array_keys($this->form));

        // Load breeds if type is already set
        if ($this->form['type']) {
            $this->loadBreeds($this->form['type']);
        }

        $this->showModal = true;
    }

    public function close()
    {
        $this->showModal = false;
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

        $pet = Pet::findOrFail($this->petId);

        // handle image upload
        if ($this->image) {
            // delete old file if exists
            if ($pet->pet_image && Storage::disk('public')->exists($pet->pet_image)) {
                Storage::disk('public')->delete($pet->pet_image);
            }

            $path = $this->image->store('pets', 'public');
            $this->form['pet_image'] = $path;
        }

        $pet->update($this->form);

        $this->dispatch('petUpdated'); // tell parent to refresh
        $this->close();
    }

    public function render()
    {
        return view('livewire.admin.edit-pet-modal');
    }
}
