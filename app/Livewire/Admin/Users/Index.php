<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\Profile;
use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $selectedUserId = null;

    protected $listeners = ['userSaved' => 'closeModal'];

    public function openCreateModal()
    {
        $this->selectedUserId = null;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->selectedUserId = $id;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedUserId = null;
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['active' => !$user->active]);
    }

    public function render()
    {
        $users = User::with(['profile', 'department'])
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.admin.users.index', [
            'users' => $users
        ]);
    }
}
