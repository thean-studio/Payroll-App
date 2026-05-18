<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white flex flex-col fixed h-full">
            <div class="p-6 text-xl font-bold border-b border-slate-800 text-indigo-400">
                {{ Auth::user()->role === 'admin' ? '🚀 ADMIN PANEL' : '📅 USER PORTAL' }}
            </div>
            
            <nav class="flex-1 p-4 space-y-2">
                @if(Auth::user()->role === 'admin')
                    <a href="/admin" class="block py-2 px-4 rounded hover:bg-slate-800">🏠 Dashboard</a>
                    <a href="/users" class="block py-2 px-4 rounded hover:bg-slate-800">👤 Manage Users</a>
                    <a href="/positions" class="block py-2 px-4 rounded hover:bg-slate-800">💼 Positions</a>
                    <a href="/employees" class="block py-2 px-4 rounded hover:bg-slate-800">👔 Employees</a>
                    <a href="/payrolls" class="block py-2 px-4 rounded hover:bg-slate-800">💰 Payroll</a>
                    <a href="/attendances" class="block py-2 px-4 rounded hover:bg-slate-800">📊 Attendances</a>
                @else
                    <a href="/user" class="block py-2 px-4 rounded bg-indigo-600 shadow-lg shadow-indigo-900/50">📅 My Attendance</a>
                @endif

                <div class="border-t border-slate-800 my-4"></div>
                <a href="/logout" class="block py-2 px-4 rounded text-red-400 hover:bg-red-900/20">🚪 Logout</a>
            </nav>

            <div class="p-4 bg-slate-950/50">
                <div class="flex items-center gap-3">
                    <img src="{{ Auth::user()->photo ? asset('storage/'.Auth::user()->photo) : 'https://ui-avatars.com/api/?name='.Auth::user()->name }}" class="w-8 h-8 rounded-lg object-cover">
                    <div class="truncate">
                        <p class="text-xs font-bold truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-500 uppercase">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 ml-64 flex flex-col">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center sticky top-0 z-10">
                <h2 class="font-bold text-slate-700">Payroll v1.0</h2>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-slate-600">{{ Auth::user()->name }}</span>
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </header>

            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>