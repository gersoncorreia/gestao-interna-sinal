<?php

namespace App\Livewire\Admin\Profiles;

use App\Models\Profile;
use Livewire\Component;

class Index extends Component
{
    public $search = '';
    public $name = '';
    public $permissions = [];
    public $showModal = false;
    public $selectedId = null;

    // Available system permissions
    public $allPermissions = [
        'os' => [
            'os:view-all' => 'Ver todas as OS',
            'os:create' => 'Criar OS',
            'os:edit' => 'Editar OS',
            'os:delete' => 'Excluir OS',
            'os:approve-art' => 'Aprovar Arte',
            'os:approve-management' => 'Aprovar Gerência',
        ],
        'admin' => [
            'admin:users' => 'Gerenciar Usuários',
            'admin:departments' => 'Gerenciar Departamentos',
            'admin:service-types' => 'Gerenciar Tipos de Serviço',
            'admin:profiles' => 'Gerenciar Perfis e Permissões',
        ],
    ];

    public function openCreateModal()
    {
        $this->selectedId = null;
        $this->name = '';
        $this->permissions = [];
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $profile = Profile::findOrFail($id);
        $this->selectedId = $profile->id;
        $this->name = $profile->name;
        $this->permissions = $profile->permissions ?? [];
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3|unique:profiles,name,' . $this->selectedId,
        ]);

        if ($this->selectedId) {
            Profile::findOrFail($this->selectedId)->update([
                'name' => $this->name,
                'permissions' => $this->permissions,
            ]);
        } else {
            Profile::create([
                'name' => $this->name,
                'permissions' => $this->permissions,
            ]);
        }

        $this->showModal = false;
        $this->reset('name', 'permissions', 'selectedId');
    }

    public function render()
    {
        $profiles = Profile::where('name', 'like', '%' . $this->search . '%')->get();

        return view('livewire.admin.profiles.index', [
            'profiles' => $profiles
        ]);
    }
}
