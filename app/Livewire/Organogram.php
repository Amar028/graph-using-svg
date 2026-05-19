<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\DepartmentType;
use Livewire\Component;

class Organogram extends Component
{
    public function render()
    {
        $departmentTypes = DepartmentType::all();
        $departments = Department::active()
            ->root()
            ->with('children.departmentType')
            ->with('children.children.departmentType')
            ->with('children.children.children.departmentType')
            ->with('children.children.children.children.departmentType')
            ->get();
        
        return view('livewire.organogram-compact', [
            'departments' => $departments,
        ]);
    }
}