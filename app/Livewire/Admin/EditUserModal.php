<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\User;
use App\Services\LocationService;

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

    // Location data arrays
    public $cities = [];
    public $barangays = [];

    protected $locationService;

    /**
     * Get location service safely
     */
    private function getLocationService()
    {
        if (!$this->locationService) {
            $this->locationService = app(LocationService::class);
        }
        return $this->locationService;
    }

    /**
     * Handle region change - fetch cities
     */
    public function updatedFormRegion()
    {
        $this->form['city'] = '';
        $this->form['barangay'] = '';
        $this->cities = [];
        $this->barangays = [];
        
        if ($this->form['region']) {
            $service = $this->getLocationService();
            if ($service) {
                $this->cities = $service->getCitiesByRegion($this->form['region']);
            }
        }
    }

    /**
     * Handle city change - fetch barangays
     */
    public function updatedFormCity()
    {
        $this->form['barangay'] = '';
        $this->barangays = [];
        
        if ($this->form['city']) {
            $service = $this->getLocationService();
            if ($service) {
                $this->barangays = $service->getBarangaysByCity($this->form['city']);
            }
        }
    }

    #[On('openUserEdit')]
    public function openModal($id)
    {
        $user = User::find($id);

        if (! $user) {
            session()->flash('error', 'User not found.');
            return;
        }

        $this->form = $user->toArray();   // 👈 convert to array para gumana sa wire:model
        
        // Reset location data
        $this->cities = [];
        $this->barangays = [];
        
        // If user has location data, populate cities and barangays
        if ($this->form['region']) {
            $service = $this->getLocationService();
            if ($service) {
                $this->cities = $service->getCitiesByRegion($this->form['region']);
                
                if ($this->form['city']) {
                    $this->barangays = $service->getBarangaysByCity($this->form['city']);
                }
            }
        }
        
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

        // Resolve location names if codes are provided
        $service = $this->getLocationService();
        if ($service) {
            if ($this->form['region']) {
                $regionName = $service->getLocationNameByCode($this->form['region'], 'region');
                if ($regionName) {
                    $validated['form']['region'] = $regionName;
                }
            }
            if ($this->form['city']) {
                $cityName = $service->getLocationNameByCode($this->form['city'], 'city');
                if ($cityName) {
                    $validated['form']['city'] = $cityName;
                }
            }
            if ($this->form['barangay']) {
                $barangayName = $service->getLocationNameByCode($this->form['barangay'], 'barangay');
                if ($barangayName) {
                    $validated['form']['barangay'] = $barangayName;
                }
            }
        }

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
