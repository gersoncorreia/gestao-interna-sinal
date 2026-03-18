<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\Profile;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Form extends Component
{
    public $userId = null;
    public $name = '';
    public $email = '';
    public $password = '';
    public $profile_id = '';
    public $department_id = '';
    public $active = true;

    protected function rules()
    {
        return [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => $this->userId ? 'nullable|min:6' : 'required|min:6',
            'profile_id' => 'required|exists:profiles,id',
            'department_id' => 'required|exists:departments,id',
        ];
    }

    public function mount($userId = null)
    {
        if ($userId) {
            $user = User::findOrFail($userId);
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->profile_id = $user->profile_id;
            $this->department_id = $user->department_id;
            $this->active = $user->active;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Authorization: Only Master can change profile, department and active status
        if ($authUser->isMaster()) {
            $data['profile_id'] = $this->profile_id;
            $data['department_id'] = $this->department_id;
            $data['active'] = $this->active;
        }

        if ($this->password) {
            $data['password'] = $this->password;
        }

        if ($this->userId) {
            $userToUpdate = User::findOrFail($this->userId);

            // Security check: cannot deactivate the Master user
            if ($userToUpdate->isMaster() && isset($data['active']) && !$data['active']) {
                $this->addError('active', 'Não é possível desativar o usuário Master.');
                return;
            }

            $userToUpdate->update($data);
        } else {
            /** @var \App\Models\User $authUser */
            $authUser = Auth::user();
            // New users MUST have profile and department set (Master handles this)
            if (!$authUser->isMaster()) {
                abort(403, 'Apenas o administrador Master pode criar novos usuários.');
            }
            User::create($data);
        }

        $this->dispatch('userSaved');
        $this->dispatch('close-modal');
    }

    public function render()
    {
        return view('livewire.admin.users.form', [
            'profiles' => Profile::all(),
            'departments' => Department::all(),
        ]);
    }
}
