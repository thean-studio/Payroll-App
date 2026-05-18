<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 h-32 w-full"></div>
        
        <div class="px-8 pb-8 -mt-16 flex flex-col md:flex-row items-center md:items-end gap-6">
            <div class="relative group">
                <div class="w-32 h-32 rounded-[2.5rem] bg-white p-2 shadow-xl">
                    <div class="w-full h-full rounded-[2rem] bg-slate-100 overflow-hidden">
                        @if($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                        @elseif(auth()->user()->photo)
                            <img src="{{ asset('storage/'.auth()->user()->photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-4xl text-slate-400">👤</div>
                        @endif
                    </div>
                </div>
                <label class="absolute bottom-1 right-1 bg-white p-2 rounded-xl shadow-lg border cursor-pointer hover:scale-110 transition">
                    <span class="text-lg">📷</span>
                    <input type="file" wire:model="photo" class="hidden" accept="image/*">
                </label>
            </div>

            <div class="flex-1 text-center md:text-left mb-2">
                <h1 class="text-3xl font-black text-slate-800 tracking-tighter">{{ auth()->user()->name }}</h1>
                <p class="text-slate-500 font-medium">{{ auth()->user()->email }}</p>
            </div>

            @if($photo)
                <button wire:click="updatePhoto" wire:loading.attr="disabled" class="mb-2 bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-indigo-200">
                    <span wire:loading.remove wire:target="updatePhoto">💾 Simpan Foto</span>
                    <span wire:loading wire:target="updatePhoto">⏳ Mengunggah...</span>
                </button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-center items-center text-center">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-400 mb-2">Waktu Lokal</p>
            <h2 class="text-5xl font-black text-slate-800 tracking-tighter" id="liveClock">{{ now()->format('H:i') }}</h2>
            <p class="text-slate-400 font-bold uppercase text-[11px] mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="bg-white p-4 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center min-h-[160px]">
            @if($hasAttendedToday)
                <div class="w-full bg-emerald-50 border border-emerald-100 p-8 rounded-[2rem] text-center">
                    <div class="text-2xl mb-1">✅</div>
                    <h3 class="text-emerald-700 font-black uppercase tracking-widest text-xs">Presensi Hari Ini Selesai</h3>
                </div>
            @else
                <div class="flex w-full gap-2">
                    <select wire:model="status" class="flex-1 p-4 bg-slate-50 border-none rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Status --</option>
                        <option value="present">Hadir</option>
                        <option value="sick">Sakit</option>
                        <option value="permit">Izin</option>
                    </select>
                    <button wire:click="save" class="bg-indigo-600 text-white px-8 rounded-2xl font-bold hover:bg-indigo-700 transition">Kirim</button>
                </div>
            @endif
        </div>
    </div>

    @if (session()->has('message'))
        <div class="fixed bottom-6 right-6 bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl animate-bounce">
            {{ session('message') }}
        </div>
    @endif
</div>

<script>
    setInterval(() => {
        const now = new Date();
        document.getElementById('liveClock').innerText = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    }, 1000);
</script>