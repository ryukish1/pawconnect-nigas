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

            $response = Http::timeout(10)->get($apiUrl);

            if ($response->successful()) {
                $this->breeds = collect($response->json())
                    ->pluck('name')
                    ->toArray();
            } else {
                $this->breeds = $this->getFallbackBreeds($type);
            }
        } catch (\Exception $e) {
            // Use fallback breeds if API fails
            $this->breeds = $this->getFallbackBreeds($type);
        } finally {
            $this->loadingBreeds = false;
        }
    }

    private function getFallbackBreeds($type)
    {
        if ($type === 'dog') {
            return [
                'Golden Retriever',
                'Labrador Retriever',
                'German Shepherd',
                'French Bulldog',
                'Bulldog',
                'Poodle',
                'Beagle',
                'Rottweiler',
                'German Shorthaired Pointer',
                'Yorkshire Terrier',
                'Siberian Husky',
                'Dachshund',
                'Boxer',
                'Great Dane',
                'Chihuahua',
                'Shih Tzu',
                'Boston Terrier',
                'Border Collie',
                'Australian Shepherd',
                'Maltese',
                'Mixed Breed'
            ];
        } else {
            return [
                'Persian',
                'Maine Coon',
                'British Shorthair',
                'Ragdoll',
                'American Shorthair',
                'Scottish Fold',
                'Sphynx',
                'Russian Blue',
                'Siamese',
                'Abyssinian',
                'Birman',
                'Oriental Shorthair',
                'Devon Rex',
                'Cornish Rex',
                'Manx',
                'Norwegian Forest Cat',
                'Himalayan',
                'Exotic Shorthair',
                'Burmese',
                'Mixed Breed'
            ];
        }
    }

    public function save()
    {
        $this->validate();

        $pet = Pet::findOrFail($this->petId);

        // handle image upload
        if ($this->image) {
            // Ensure directory exists
            if (!file_exists(public_path('images/pets'))) {
                mkdir(public_path('images/pets'), 0777, true);
            }

            // delete old file if exists
            if ($pet->pet_image && file_exists(public_path('images/pets/' . $pet->pet_image))) {
                unlink(public_path('images/pets/' . $pet->pet_image));
            }

            $filename = time() . '_' . $this->image->getClientOriginalName();
            
            // Move file directly to public/images/pets
            $this->image->move(public_path('images/pets'), $filename);
            
            // Store the filename in database
            $this->form['pet_image'] = $filename;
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
