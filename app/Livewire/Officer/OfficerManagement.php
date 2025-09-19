<?php

namespace App\Livewire\Officer;

use Livewire\Component;
use App\Models\Officer;

class OfficerManagement extends Component
{
    public $officers;

    public function mount()
    {
        $this->officers = Officer::latest()->get();
    }

    public function render()
    {
        return view('livewire.officers.officer-management');
    }
}
