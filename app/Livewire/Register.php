<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\LocationService;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $phone = '';
    public $region = '';
    public $city = '';
    public $barangay = '';
    public $password = '';
    public $password_confirmation = '';

    // Location names for storage
    public $region_name = '';
    public $city_name = '';
    public $barangay_name = '';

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

    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email:rfc,dns|unique:users,email',
        'phone' => ['nullable', 'regex:/^(09\d{9}|\+639\d{9})$/'],
        'region' => 'required',
        'city' => 'required',
        'barangay' => 'required',
        'password' => 'required|confirmed|min:8',
    ];

    protected $messages = [
        'first_name.required' => 'First name is required.',
        'last_name.required' => 'Last name is required.',
        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email is already registered.',
        'phone.regex' => 'Please enter a valid Philippine phone number (09xxxxxxxxx or +639xxxxxxxxx).',
        'region.required' => 'Please select a region.',
        'city.required' => 'Please select a city.',
        'barangay.required' => 'Please select a barangay.',
        'password.required' => 'Password is required.',
        'password.confirmed' => 'Password confirmation does not match.',
        'password.min' => 'Password must be at least 8 characters.',
    ];

    /**
     * Handle region change - fetch cities
     */
    public function updatedRegion()
    {
        $this->city = '';
        $this->barangay = '';
        $this->city_name = '';
        $this->barangay_name = '';
        $this->cities = [];
        $this->barangays = [];
        
        if ($this->region) {
            $service = $this->getLocationService();
            if ($service) {
                $this->region_name = $service->getLocationNameByCode($this->region, 'region');
                $this->cities = $service->getCitiesByRegion($this->region);
            }
        }
    }

    /**
     * Handle city change - fetch barangays
     */
    public function updatedCity()
    {
        $this->barangay = '';
        $this->barangay_name = '';
        $this->barangays = [];
        
        if ($this->city) {
            $service = $this->getLocationService();
            if ($service) {
                $this->city_name = $service->getLocationNameByCode($this->city, 'city');
                $this->barangays = $service->getBarangaysByCity($this->city);
            }
        }
    }

    /**
     * Handle barangay change - store name
     */
    public function updatedBarangay()
    {
        if ($this->barangay) {
            $service = $this->getLocationService();
            if ($service) {
                $this->barangay_name = $service->getLocationNameByCode($this->barangay, 'barangay');
            }
        }
    }

    public function register()
    {
        $this->validate();

        // Resolve location names if not already set
        $service = $this->getLocationService();
        if ($service) {
            if (!$this->region_name && $this->region) {
                $this->region_name = $service->getLocationNameByCode($this->region, 'region');
            }
            if (!$this->city_name && $this->city) {
                $this->city_name = $service->getLocationNameByCode($this->city, 'city');
            }
            if (!$this->barangay_name && $this->barangay) {
                $this->barangay_name = $service->getLocationNameByCode($this->barangay, 'barangay');
            }
        }

        $user = User::create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'region' => $this->region_name, // Store name instead of code
            'city' => $this->city_name,     // Store name instead of code
            'barangay' => $this->barangay_name, // Store name instead of code
            'password' => Hash::make($this->password),
        ]);

        // Reset form
        $this->reset();

        // Show success message and redirect to login
        session()->flash('success', 'Registration successful! Please log in.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.register')
            ->layout('layouts.auth');
    }
}
