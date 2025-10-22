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

        // Handle image upload
        if ($this->pet_image) {
            // Ensure directory exists
            if (!file_exists(public_path('images/pets'))) {
                mkdir(public_path('images/pets'), 0777, true);
            }

            $filename = time() . '_' . $this->pet_image->getClientOriginalName();
            
            // Move file directly to public/images/pets
            $this->pet_image->move(public_path('images/pets'), $filename);
            
            // Store the filename in database
            $this->form['pet_image'] = $filename;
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
