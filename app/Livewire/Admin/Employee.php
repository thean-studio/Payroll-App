<?php

namespace App\Livewire\Admin;
use App\Models\Employee as ModelsEmployee;
use App\Models\Position;
use App\Models\User;
use Livewire\Component;

class Employee extends Component
{
    public $user_id;
    public $position_id;
    public $salary;
    public $idEdit;
    public $editCheck = false;
    public $search = '';

    public function render()
    {
        $users = User::all();
        $positions = Position::all();
        $employees = ModelsEmployee::whereHas('user', function($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
        })->get();
        return view('livewire.admin.employee', compact('users', 'positions', 'employees'));
    }

    public function store()
    {
        $this->validate([
            'user_id' => 'required|unique:employees,user_id', // Prevent duplicate employees
            'position_id' => 'required',
            'salary' => 'required|numeric|min:0'
        ]);

        ModelsEmployee::create([
            'user_id' => $this->user_id,
            'position_id' => $this->position_id,
            'salary' => $this->salary
        ]);

        $this->clear();
        session()->flash('message', 'Employee record created!');
    }

    public function destroy($id){
        $employees = ModelsEmployee::find($id);
        $employees->delete();
        session()->flash('message', 'Employee deleted successfully!');
    }

    public function edit($id){
        $employees = ModelsEmployee::find($id);
        $this->user_id = $employees->user_id;
        $this->position_id = $employees->position_id;
        $this->salary = $employees->salary;
        $this->idEdit = $id;
        $this->editCheck = true;
    }

    public function update($id){
        $validated = $this->validate(
            [
                'user_id' => 'required',
                'position_id' => 'required',
                'salary' => 'required'
            ]
        );

        $employees = ModelsEmployee::find($id);
        $employees->update($validated);
        session()->flash('message', 'Employee updated successfully!');
        $this->clear();
    }

    public function clear(){    
        $this->user_id = '';
        $this->position_id = '';
        $this->salary = '';
        $this->editCheck = false;
    }
}
