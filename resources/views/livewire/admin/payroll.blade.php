<div class="grid grid-cols-1 lg:grid-cols-4 gap-8 w-full">
    
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 h-fit">
        <h3 class="text-xl font-bold text-slate-800 mb-6">Process Payroll</h3>
        
        <div class="space-y-5">
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-2">Employee</label>
                <select wire:model.live="employee_id" class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Employee --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-2">Payment Date</label>
                <input type="date" wire:model="period" class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-2">Basic Salary (Auto)</label>
                <div class="w-full p-3 bg-slate-100 text-slate-500 rounded-2xl font-mono font-bold">
                    Rp {{ number_format($basic_salary, 0, ',', '.') }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest block mb-2">Allowance (+)</label>
                    <input type="number" wire:model.live="allowance" class="w-full p-3 bg-emerald-50 border-none rounded-2xl ring-1 ring-emerald-100 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-rose-500 uppercase tracking-widest block mb-2">Deduction (-)</label>
                    <input type="number" wire:model.live="deduction" class="w-full p-3 bg-rose-50 border-none rounded-2xl ring-1 ring-rose-100 focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div class="p-6 bg-slate-900 rounded-3xl text-center shadow-xl shadow-indigo-100">
                <p class="text-[10px] text-slate-400 uppercase font-black tracking-[0.2em] mb-1">Final Net Salary</p>
                <h2 class="text-3xl font-black text-white">
                    Rp {{ number_format(((float)$basic_salary + (float)$allowance) - (float)$deduction, 0, ',', '.') }}
                </h2>
            </div>

            <button wire:click="store" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg transition duration-300">
                Save
            </button>
        </div>
    </div>

    <div class="lg:col-span-3 w-full bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 bg-slate-50 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full">
            <div>
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Kalkulasi Gaji Karyawan</h3>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Periode Bulan: {{ now()->translatedFormat('F Y') }}</p>
            </div>
            
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative w-full sm:w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        🔍
                    </span>
                    <input type="text" wire:model.live="search" placeholder="Search employee..." 
                        class="w-full pl-9 pr-4 py-2 bg-white text-sm text-slate-700 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition">
                </div>
                
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-md shadow-indigo-100 whitespace-nowrap">
                    📊 Cetak Laporan
                </button>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse table-fixed min-w-[850px]">
                <thead>
                    <tr class="bg-slate-100/50 text-slate-400 uppercase text-[10px] font-black tracking-widest border-b border-slate-100">
                        <th class="py-4 px-6 w-[12%] text-center">Employee</th>
                        <th class="py-4 px-6 w-[28%]">Nama</th>
                        <th class="py-4 px-6 w-[18%] text-right">(Allowance)</th>
                        <th class="py-4 px-6 w-[18%] text-right">(Deduction)</th>
                        <th class="py-4 px-6 w-[18%] text-right">(Net Salary)</th>
                        <th class="py-4 px-6 w-[10%] text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @foreach($payrolls as $payroll)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="py-4 px-6 flex justify-center">
                            <div class="w-11 h-11 rounded-2xl bg-slate-100 overflow-hidden border border-slate-200/60 shadow-sm group-hover:scale-105 transition duration-300">
                                @if($payroll->user?->photo)
                                    <img src="{{ asset('storage/' . $payroll->user->photo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xl bg-indigo-50 text-indigo-500 font-bold">
                                        {{ $payroll->user ? strtoupper(substr($payroll->user->name, 0, 1)) : '?' }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        
                        <td class="py-4 px-6">
                            <p class="font-bold text-slate-800 tracking-tight truncate">{{ $payroll->employee?->user?->name ?? 'N/A' }}</p>
                            <p class="text-xs text-slate-400 font-medium truncate">{{ $payroll->employee?->user?->email ?? 'N/A' }}</p>
                        </td>
                        
                        <td class="py-4 px-6 text-right font-semibold text-emerald-600">
                            {{ number_format($payroll->allowance, 0, ',', '.') }}
                        </td>
                        
                        <td class="py-4 px-6 text-right font-semibold text-rose-600">
                            {{ number_format($payroll->deduction, 0, ',', '.') }}
                        </td>
                        
                        <td class="py-4 px-6 text-right">
                            <span class="inline-block px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl font-black text-xs border border-indigo-100/50">
                                Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}
                            </span>
                        </td>
                        
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <button wire:click="update({{ $payroll->id }})" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition" title="Edit Payroll">
                                    ✏️
                                </button>
                                <button wire:click="delete({{ $payroll->id }})" wire:confirm="Are you sure you want to delete this payroll record?" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Delete Payroll">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>