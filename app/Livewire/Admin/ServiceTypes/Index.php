<?php

namespace App\Livewire\Admin\ServiceTypes;

use App\Models\ServiceType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $description = '';
    public $showModal = false;
    public $selectedId = null;

    public function openCreateModal()
    {
        $this->selectedId = null;
        $this->name = '';
        $this->description = '';
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $type = ServiceType::findOrFail($id);
        $this->selectedId = $type->id;
        $this->name = $type->name;
        $this->description = $type->description;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3|unique:service_types,name,' . $this->selectedId,
            'description' => 'required|min:5',
        ]);

        if ($this->selectedId) {
            ServiceType::findOrFail($this->selectedId)->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        } else {
            ServiceType::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
        }

        $this->showModal = false;
        $this->reset('name', 'description', 'selectedId');
    }

    public function render()
    {
        $serviceTypes = ServiceType::where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.admin.service-types.index', [
            'serviceTypes' => $serviceTypes
        ]);
    }
}
