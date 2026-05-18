<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">System Accounts</h1>
            <p class="text-sm text-slate-500">Manage login credentials and access levels for all staff.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 h-fit sticky top-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6">
                {{ $editCheck ? 'Modify Account' : 'Create New Account' }}
            </h3>
            
            <form wire:submit.prevent="{{ $editCheck ? 'update('.$editId.')' : 'store' }}" class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block ml-1">Full Name</label>
                    <input type="text" wire:model="name" placeholder="e.g. John Doe" 
                           class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                    @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block ml-1">Email Address</label>
                    <input type="email" wire:model="email" placeholder="john@company.com" 
                           class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                    @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block ml-1">
                        {{ $editCheck ? 'New Password (Leave blank to keep)' : 'Password' }}
                    </label>
                    <input type="password" wire:model="password" 
                           class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition">
                    @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block ml-1">Access Role</label>
                    <select wire:model="role" class="w-full p-3 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition appearance-none">
                        <option value="">-- Select Role --</option>
                        <option value="admin">Administrator</option>
                        <option value="user">Standard User</option>
                    </select>
                    @error('role') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 space-y-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-2xl shadow-lg shadow-indigo-100 transition flex items-center justify-center gap-2">
                        <span>{{ $editCheck ? '💾 Update Account' : '👤 Create User' }}</span>
                    </button>
                    
                    @if($editCheck)
                        <button type="button" wire:click="clear" class="w-full py-2 text-slate-400 text-sm font-medium hover:text-slate-600 transition">
                            Cancel Editing
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100 flex items-center">
                <span class="ml-4 mr-3 text-slate-400">🔍</span>
                <input type="text" wire:model.live.debounce.300ms="keyword" 
                       placeholder="Search by name or email..." 
                       class="w-full bg-transparent border-none focus:ring-0 text-slate-600 placeholder-slate-400">
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">
                            <th class="px-6 py-4">User Details</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($users as $item)
                        <tr class="hover:bg-slate-50/50 transition group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-700 leading-none mb-1">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $item->role === 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                                    {{ $item->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="edit({{ $item->id }})" class="p-2 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-100 transition" title="Edit">
                                        ✏️
                                    </button>
                                    <button wire:confirm="Delete this user? This cannot be undone." wire:click="destroy({{ $item->id }})" class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition" title="Delete">
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($users->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-slate-400 italic">No users found matching your search.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>