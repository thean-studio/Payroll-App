<?php

namespace App\Livewire\Admin;

use App\Models\Position as ModelsPosition;
use Livewire\Component;

class Position extends Component
{
    public $name;
    public $editCheck = false;
    public $editId;
    public $keyword;

    public function render()
    {
        $positions = ModelsPosition::where('name', 'like', '%' . $this->keyword . '%')->get();
        return view('livewire.admin.position', compact('positions'));
    }
    
    public function store(){
        $validated = $this->validate(
            [
                'name' => 'required',
            ]
        );

        ModelsPosition::create($validated);
        session()->flash('message', 'Position created successfully!');
        $this->clear();
    }

    public function destroy($id){
        $positions = ModelsPosition::find($id);
        $positions->delete();
        session()->flash('message', 'Position deleted successfully!');
    }

    public function edit($id){
        $positions = ModelsPosition::find($id);
        $this->name = $positions->name;
        $this->editId = $id;
        $this->editCheck = true;
    }

    public function update($id){
        $validated = $this->validate(
            [
                'name' => 'required',
            ]
        );

        $positions = ModelsPosition::find($id);
        $positions->update($validated);
        session()->flash('message', 'Position updated successfully!');
        $this->clear();
    }

    public function clear(){    
        $this->name = '';
        $this->editId = '';
        $this->editCheck = false;
    }
}