<?php

namespace App\Livewire\Admin;

use App\Models\Employee;
use App\Models\Payroll as ModelsPayroll;
use Livewire\Component;

class Payroll extends Component
{
    public $employee_id, $period, $allowance = 0, $deduction = 0;
    public $basic_salary = 0; // This will be auto-filled
    public $editCheck = false;
    public $idEdit;
    public $search = '';

    // This function runs automatically when employee_id is selected in the UI
    public function updatedEmployeeId($value)
    {
        if ($value) {
            $employee = Employee::find($value);
            $this->basic_salary = $employee ? $employee->salary : 0;
        } else {
            $this->basic_salary = 0;
        }
    }

    public function store()
    {
        $this->validate([
            'employee_id' => 'required',
            'period'      => 'required|date', // Use 'date' for the payment date
            'allowance'   => 'required|numeric|min:0',
            'deduction'   => 'required|numeric|min:0',
        ]);

        // Final calculation
        $net_salary = ($this->basic_salary + $this->allowance) - $this->deduction;

        ModelsPayroll::create([
            'employee_id' => $this->employee_id,
            'period'      => $this->period,
            'allowance'   => $this->allowance,
            'deduction'   => $this->deduction,
            'net_salary'  => $net_salary,
        ]);

        session()->flash('message', 'Payroll recorded successfully!');
        $this->clear();
    }

    public function editPayroll($id)
    {
        $payroll = ModelsPayroll::findOrFail($id);
        $this->employee_id = $payroll->employee_id;
        $this->period = $payroll->period->format('Y-m-d'); // Format for date input
        $this->allowance = $payroll->allowance;
        $this->deduction = $payroll->deduction;
        $this->basic_salary = $payroll->basic_salary; // Assuming you have this field in your model
        $this->editCheck = true;
        $this->idEdit = $id;
    }

    public function update()
    {
        $this->validate([
            'employee_id' => 'required',
            'period'      => 'required|date',
            'allowance'   => 'required|numeric|min:0',
            'deduction'   => 'required|numeric|min:0',
        ]);

        $net_salary = ($this->basic_salary + $this->allowance) - $this->deduction;

        $payroll = ModelsPayroll::findOrFail($this->idEdit);
        $payroll->update([
            'employee_id' => $this->employee_id,
            'period'      => $this->period,
            'allowance'   => $this->allowance,
            'deduction'   => $this->deduction,
            'net_salary'  => $net_salary,
        ]);

        session()->flash('message', 'Payroll updated successfully!');
        $this->clear();
    }

    public function delete($id)
    {
        $payroll = ModelsPayroll::findOrFail($id);
        $payroll->delete();
        session()->flash('message', 'Payroll deleted successfully!');
    }

    public function clear()
    {
        $this->reset(['employee_id', 'period', 'allowance', 'deduction', 'basic_salary', 'editCheck']);
    }

    public function render()
    {
        return view('livewire.admin.payroll', [
            'employees' => Employee::with('user')->get(),
            'payrolls' => ModelsPayroll::with('employee.user')
                ->whereHas('employee.user', function($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('email', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10)
        ]);
    }

    // Inside App\Livewire\Admin\Payroll.php

    public function updatedAllowance($value)
    {
        $this->allowance = $value === '' ? 0 : (float)$value;
    }

    public function updatedDeduction($value)
    {
        $this->deduction = $value === '' ? 0 : (float)$value;
    }
}