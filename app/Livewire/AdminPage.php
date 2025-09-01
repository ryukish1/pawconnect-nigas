<?php
namespace App\Livewire;

use Livewire\Component;

class AdminPage extends Component
{
    public string $page = 'dashboard';

    public function render()
    {
        return view('livewire.admin-page');
    }
}
