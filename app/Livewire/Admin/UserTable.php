<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class UserTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'newest'; // 👈 default sort option

    // Reset to first page when search or filter changes
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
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

    public function delete($id)
    {
        User::findOrFail($id)->delete();
        $this->dispatch('userUpdated');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('first_name', 'like', "%{$this->search}%")
                      ->orWhere('last_name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('phone', 'like', "%{$this->search}%");
                });
            })
            ->when($this->sortBy, function ($query) {
                switch ($this->sortBy) {
                    case 'name_asc':
                        $query->orderBy('first_name', 'asc');
                        break;
                    case 'name_desc':
                        $query->orderBy('first_name', 'desc');
                        break;
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'newest':
                    default:
                        $query->orderBy('created_at', 'desc');
                        break;
                }
            })
            ->paginate(5);

        return view('livewire.admin.user-table', [
            'users' => $users,
        ])->layout('admin.layout');
    }
}
