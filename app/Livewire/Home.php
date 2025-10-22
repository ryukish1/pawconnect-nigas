<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Home extends Component
{
    public function render()
    {
        $user = Auth::user(); // currently logged in user
        return view('livewire.home', compact('user'))
            ->layout('components.app-layout');
    }
}
