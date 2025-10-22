<?php

namespace App\Livewire;

use App\Models\Pet;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Pets extends Component
{
    public $pets;
    public $search = '';
    public $type = '';
    public $breed = '';
    public $sex = '';

    public function mount()
    {
        $this->pets = Pet::whereIn('status', ['available', 'reserved', 'adopted'])->get();
    }

    public function searchPets()
    {
        $query = Pet::whereIn('status', ['available', 'reserved', 'adopted']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('pet_name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhere('breed', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->breed) {
            $query->where('breed', $this->breed);
        }

        if ($this->sex) {
            $query->where('gender', $this->sex);
        }

        $this->pets = $query->get();
    }

    /**
     * Handle adoption button click
     * Redirects to adoption form if user is authenticated,
     * otherwise redirects to login
     */
    public function adoptPet($petId)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('message', 'Please log in to start the adoption process.');
        }
        
        return redirect()->route('adoption.show', $petId);
    }

    public function render()
    {
        return view('livewire.pets')
            ->layout('components.app-layout');
    }
}
