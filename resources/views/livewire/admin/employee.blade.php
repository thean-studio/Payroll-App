<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Employee Directory</h1>
            <p class="text-sm text-slate-500">Assign users to positions and manage their base salary.</p>
        </div>
        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                🔍
            </span>
            <input type="text" wire:model.live="search" placeholder="Search employee..." 
                class="w-full pl-9 pr-4 py-2 bg-white text-sm text-slate-700 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition">
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 h-fit">
            <h3 class="text-lg font-bold text-slate-800 mb-6">{{ $editCheck ? 'Update Employee' : 'Register Employee' }}</h3>
            
            <form wire:submit.prevent="{{ $editCheck ? 'update('.$idEdit.')' : 'store' }}" class="space-y-5">
                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 block">Select User</label>
                    <select wire:model="user_id" class="w-full p-3 bg-slate-50 border-none rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                        <option value="">-- Choose User --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-xs text-rose-500 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 block">Job Position</label>
                    <select wire:model="position_id" class="w-full p-3 bg-slate-50 border-none rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                        <option value="">-- Choose Position --</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}">{{ $position->name }}</option>
                        @endforeach
                    </select>
                    @error('position_id') <span class="text-xs text-rose-500 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 block">Monthly Salary (Rp)</label>
                    <input type="number" wire:model="salary" class="w-full p-3 bg-slate-50 border-none rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                    @error('salary') <span class="text-xs text-rose-500 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-100 transition">
                        {{ $editCheck ? 'Update' : 'Save Employee' }}
                    </button>
                    @if($editCheck)
                        <button type="button" wire:click="clear" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Cancel</button>
                    @endif
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr class="text-xs font-bold text-slate-500 uppercase tracking-widest">
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Position</th>
                        <th class="px-6 py-4 text-right">Salary</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($employees as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-slate-700">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 text-sm">{{ $item->position->name }}</td>
                        <td class="px-6 py-4 text-right font-mono text-indigo-600 font-bold">
                            Rp {{ number_format($item->salary, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <button wire:click="edit({{ $item->id }})" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition">✏️</button>
                            <button wire:confirm="Are you sure?" wire:click="destroy({{ $item->id }})" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition">🗑️</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>