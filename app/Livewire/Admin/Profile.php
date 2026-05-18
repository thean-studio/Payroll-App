<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    public $photo;
    public $showProfile = false;

    public function toggleProfile()
    {
        $this->showProfile = !$this->showProfile;
    }

    public function updatePhoto()
    {
        $this->validate([
            'photo' => 'image|max:1024', // 1MB Max
        ]);

        $user = User::find(Auth::id());

        if ($this->photo) {
            // Delete old photo from storage if it exists
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            // Store new photo and update database
            $path = $this->photo->store('photos', 'public');
            $user->update(['photo' => $path]);

            $this->photo = null;
            $this->showProfile = false;
            session()->flash('message', 'Profile picture updated successfully!');
        }
    }

    public function render()
    {
        return view('livewire.user.attendance');
    }
}