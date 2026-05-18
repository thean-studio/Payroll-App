<div class="p-6">
    <div class="bg-white p-8 rounded-3xl shadow-xl max-w-md mx-auto">
        <div class="flex flex-col items-center">
            
            <div class="w-24 h-24 mb-4">
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/'.Auth::user()->photo) }}" class="w-24 h-24 rounded-full object-cover border-4 border-indigo-500">
                @else
                    <div class="w-24 h-24 rounded-full bg-indigo-600 flex items-center justify-center text-white text-3xl font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <h2 class="text-xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
            <p class="text-gray-500 text-sm mb-4">Administrator</p>

            <button wire:click="toggleProfile" class="text-indigo-600 text-sm font-bold hover:underline">
                {{ $showProfile ? '✕ Cancel' : '✎ Change Profile Picture' }}
            </button>

            @if($showProfile)
                <div class="mt-4 flex flex-col items-center gap-3">
                    <input type="file" wire:model="photo" class="text-xs">
                    
                    <button wire:click="updatePhoto" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold">
                        Upload Now
                    </button>
                </div>
            @endif

            @if (session('message'))
                <p class="mt-4 text-green-600 text-sm font-bold">{{ session('message') }}</p>
            @endif

        </div>
    </div>
</div>