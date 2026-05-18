<div class="space-y-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Attendance Master List</h1>
                <p class="text-sm text-slate-500">Live monitoring of all employee check-ins.</p>
            </div>
            
            <div class="relative">
                <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">🔍</span>
                <input type="text" wire:model.live="keyword" 
                       class="pl-12 pr-6 py-3 w-full md:w-80 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition shadow-sm" 
                       placeholder="Search by name...">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-xs font-bold text-slate-500 uppercase tracking-widest">
                    <th class="px-8 py-4 w-16">#</th>
                    <th class="px-8 py-4">Employee</th>
                    <th class="px-8 py-4">Date</th>
                    <th class="px-8 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($attendances as $item)  
                <tr wire:key="admin-att-{{ $item->id }}" class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-5 text-slate-400 text-sm font-mono">{{ $loop->iteration }}</td>
                    <td class="px-8 py-5">
                        <span class="font-bold text-slate-700">{{ $item->user->name ?? 'User Deleted' }}</span>
                    </td>
                    <td class="px-8 py-5 text-slate-600 text-sm">
                        {{ \Carbon\Carbon::parse($item->date)->format('D, d M Y') }}
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider
                            {{ $item->status == 'present' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $item->status == 'absent' ? 'bg-rose-100 text-rose-700' : '' }}
                            {{ $item->status == 'sick' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $item->status == 'permit' ? 'bg-sky-100 text-sky-700' : '' }}
                        ">
                            {{ $item->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <span class="text-4xl">🔎</span>
                            <p class="text-slate-400 italic">No records found for "{{ $keyword }}".</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>