<?php

namespace App\Livewire\User;

use App\Models\Attendance as ModelsAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Attendance extends Component
{
    use WithFileUploads, WithPagination;

    public $status, $photo;
    public $hasAttendedToday = false;
    public $totalAttendance, $totalPresent, $totalSick, $totalAbsent, $totalPermit;

    public function mount()
    {
        $this->loadStats();
        $this->checkStatus();
    }

    public function checkStatus()
    {
        $this->hasAttendedToday = ModelsAttendance::where('user_id', Auth::id())
            ->where('date', now()->toDateString())
            ->exists();
    }

    public function loadStats()
    {
        $uid = Auth::id();
        $this->totalAttendance = ModelsAttendance::where('user_id', $uid)->count();
        $this->totalPresent    = ModelsAttendance::where('user_id', $uid)->where('status', 'present')->count();
        $this->totalSick       = ModelsAttendance::where('user_id', $uid)->where('status', 'sick')->count();
        $this->totalAbsent     = ModelsAttendance::where('user_id', $uid)->where('status', 'absent')->count();
        $this->totalPermit     = ModelsAttendance::where('user_id', $uid)->where('status', 'permit')->count();
    }

    public function updatePhoto()
    {
        $this->validate(['photo' => 'image|max:1024']);
        $user = Auth::user();

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $path = $this->photo->store('profile-photos', 'public');
        $user->update(['photo' => $path]);

        $this->reset('photo');
        session()->flash('message', 'Foto profil diperbarui!');
    }

    public function save()
    {
        $this->validate(['status' => 'required|in:present,absent,sick,permit']);

        if ($this->hasAttendedToday) {
            session()->flash('error', 'Sudah absen hari ini.');
            return;
        }

        ModelsAttendance::create([
            'user_id' => Auth::id(),
            'date'    => now()->toDateString(),
            'status'  => $this->status
        ]);

        $this->checkStatus();
        $this->loadStats();
        session()->flash('message', 'Absensi berhasil!');
    }

    public function render()
    {
        return view('livewire.user.attendance', [
            'attendances' => ModelsAttendance::where('user_id', Auth::id())->latest('date')->paginate(5)
        ]);
    }
}