<?php

namespace App\Livewire\Admin;

use App\Models\Attendance;
use Livewire\Component;
use Livewire\WithPagination;

class Attendances extends Component
{
    use WithPagination;

    public $keyword = ''; // Add this line!

    public function render()
    {
        return view('livewire.admin.attendances', [
            'attendances' => Attendance::with('user')
                ->whereHas('user', function($query) {
                    $query->where('name', 'like', '%' . $this->keyword . '%');
                })
                ->latest()
                ->paginate(10)
        ]);
    }
}