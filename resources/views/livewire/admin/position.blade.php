<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Job Positions</h2>
            <p class="text-sm text-slate-500">Manage the roles available in your company</p>
        </div>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">🔍</span>
            <input wire:model.live.debounce.300ms="keyword" type="text" placeholder="Search roles..." 
                   class="pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition">
        </div>
    </div>

    <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-1 bg-slate-50 p-6 rounded-2xl h-fit">
            <h3 class="font-bold text-slate-800 mb-4">{{ $editCheck ? 'Edit Position' : 'Add New Position' }}</h3>
            <div class="space-y-4">
                <input wire:model="name" type="text" placeholder="Position Name (e.g. Senior Dev)" 
                       class="w-100 py-3 px-4 bg-white border-none rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                @error('name') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                
                <button wire:click="{{ $editCheck ? 'update('.$editId.')' : 'store' }}" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-100 transition">
                    {{ $editCheck ? 'Save Changes' : 'Create Position' }}
                </button>
                @if($editCheck)
                    <button wire:click="clear" class="w-full text-slate-500 text-sm font-medium">Cancel</button>
                @endif
            </div>
        </div>

        <div class="md:col-span-2">
            <div class="overflow-hidden rounded-xl border border-slate-100">
                <table class="w-full text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase">Position Name</th>
                            <th class="p-4 text-xs font-bold text-slate-500 uppercase text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($positions as $pos)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 font-medium text-slate-700">{{ $pos->name }}</td>
                            <td class="p-4 text-right space-x-2">
                                <button wire:click="edit({{ $pos->id }})" class="text-amber-500 hover:text-amber-600 font-bold text-sm">Edit</button>
                                <button wire:confirm="Delete this position?" wire:click="destroy({{ $pos->id }})" class="text-rose-500 hover:text-rose-600 font-bold text-sm">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>