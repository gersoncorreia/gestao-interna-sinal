<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $showModal = false;
    public $selectedId = null;

    public function openCreateModal()
    {
        $this->selectedId = null;
        $this->name = '';
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $dept = Department::findOrFail($id);
        $this->selectedId = $dept->id;
        $this->name = $dept->name;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3|unique:departments,name,' . $this->selectedId,
        ]);

        if ($this->selectedId) {
            Department::findOrFail($this->selectedId)->update(['name' => $this->name]);
        } else {
            Department::create(['name' => $this->name]);
        }

        $this->showModal = false;
        $this->reset('name', 'selectedId');
    }

    public function render()
    {
        $departments = Department::where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.admin.departments.index', [
            'departments' => $departments
        ]);
    }
}
