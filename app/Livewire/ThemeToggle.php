<?php

namespace App\Livewire;

use Livewire\Component;

class ThemeToggle extends Component
{
    public $theme = 'dark';

    public function mount()
    {
        // Theme is primarily handled by JS in app.blade.php for zero-flash loading,
        // but we can track state here if needed for backend logic.
    }

    public function render()
    {
        return view('livewire.theme-toggle');
    }
}
