<?php

namespace App\Livewire\Admin;
use App\Models\User as ModelsUser;
use Livewire\Component;

class User extends Component
{
    public $name;
    public $email;
    public $password;
    public $role;
    public $editCheck = false;
    public $editId;
    public $keyword;
    public function render()
    {
        $users = ModelsUser::where('name', 'like', '%' . $this->keyword . '%')->orWhere('email', 'like', '%' . $this->keyword . '%')->get();
        return view('livewire.admin.user', compact('users'));
    }

    public function store(){
        $validated = $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $validated['password'] = bcrypt($this->password); // HASHING ADDED

        ModelsUser::create($validated);
        session()->flash('message', 'User created successfully!');
        $this->clear();
    }

    public function update($id){
        $validated = $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required',
        ]);

        $user = ModelsUser::find($id);
        
        // Only update password if a new one is provided
        if($this->password) {
            $validated['password'] = bcrypt($this->password);
        }

        $user->update($validated);
        session()->flash('message', 'User updated successfully!');
        $this->clear();
    }

    public function edit($id){
        $user = ModelsUser::find($id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->editId = $id;
        $this->editCheck = true;
    }
    
    public function delete($id){
        ModelsUser::destroy($id);
        session()->flash('message', 'User deleted successfully!');
    }

    public function clear(){    
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = '';
        $this->editId = '';
        $this->editCheck = false;
    }
}
