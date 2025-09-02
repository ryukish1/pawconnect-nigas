<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class UserTable extends Component
{
    use WithPagination;

    public $search = '';
    public $searchBy = 'name'; // 👈 default search category

    // Reset to first page when search or filter changes
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSearchBy()
    {
        $this->resetPage();
    }

    #[\Livewire\Attributes\On('userUpdated')]
    public function refreshUsers()
    {
        $this->dispatch('$refresh');
    }

    public function edit($id)
    {
        $this->dispatch('openUserEdit', id: $id);
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                switch ($this->searchBy) {
                    case 'phone':
                        $query->where('phone', 'like', "%{$this->search}%");
                        break;

                    case 'email':
                        $query->where('email', 'like', "%{$this->search}%");
                        break;

                    case 'created_at':
                        // Match exact date (YYYY-MM-DD) or allow partial match
                        $query->whereDate('created_at', $this->search);
                        break;

                    default: // name
                        $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$this->search}%"]);
                        break;
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.user-table', [
            'users' => $users,
        ])->layout('admin.layout');
    }
}
