@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <p class="text-slate-500 font-bold text-xs uppercase">Total Employees</p>
        <h2 class="text-4xl font-black">{{ \App\Models\Employee::count() }}</h2>
    </div>
    <div class="bg-indigo-600 p-8 rounded-3xl shadow-lg text-white">
        <p class="text-indigo-200 font-bold text-xs uppercase">Monthly Payroll</p>
        <h2 class="text-4xl font-black">Rp {{ number_format(\App\Models\Payroll::sum('net_salary'), 0, ',', '.') }}</h2>
    </div>
</div>

<div class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100">
    <h3 class="text-xl font-bold mb-4">Welcome back, Admin!</h3>
    <p class="text-slate-500">You are currently viewing the management dashboard.</p>
</div>
@endsection