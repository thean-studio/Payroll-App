<div class="flex min-h-screen flex-col justify-center bg-[#0f172a] px-6 py-12 lg:px-8 relative overflow-hidden">
    
    <div class="absolute top-0 -left-4 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute bottom-0 -right-4 w-72 h-72 bg-violet-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

    <script src="https://cdn.tailwindcss.com"></script>

    <div class="sm:mx-auto sm:w-full sm:max-w-md z-10">
        <div class="flex justify-center">
            <div class="bg-indigo-500/10 p-4 rounded-3xl backdrop-blur-xl border border-indigo-500/20 shadow-2xl">
                <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Logo" class="h-12 w-auto" />
            </div>
        </div>
        <h2 class="mt-8 text-center text-3xl font-black tracking-tight text-white">
            Welcome Back
        </h2>
        <p class="mt-2 text-center text-sm text-slate-400 font-medium">
            Please enter your details to sign in to <span class="text-indigo-400">Payroll System</span>
        </p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-[400px] z-10">
        <div class="bg-white/5 backdrop-blur-2xl border border-white/10 p-8 rounded-[2.5rem] shadow-2xl">
            <form action="{{ route('ActionLogin') }}" method="POST" class="space-y-6">
                @csrf <div>
                    <label for="email" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">
                        Email Address
                    </label>
                    <div class="group relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-indigo-400 transition">
                            📧
                        </div>
                        <input id="email" type="email" name="email" required autocomplete="email" 
                            placeholder="name@company.com"
                            class="block w-full rounded-2xl bg-white/5 pl-11 pr-4 py-3.5 text-white border border-white/10 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 outline-none transition-all duration-300 placeholder:text-slate-600 sm:text-sm" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2 ml-1">
                        <label for="password" class="block text-xs font-black uppercase tracking-widest text-slate-400">
                            Password
                        </label>
                        <a href="#" class="text-[11px] font-bold text-indigo-400 hover:text-indigo-300 transition-colors uppercase tracking-tighter">
                            Forgot Password?
                        </a>
                    </div>
                    <div class="group relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-indigo-400 transition">
                            🔒
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                            placeholder="••••••••"
                            class="block w-full rounded-2xl bg-white/5 pl-11 pr-4 py-3.5 text-white border border-white/10 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 outline-none transition-all duration-300 placeholder:text-slate-600 sm:text-sm" />
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="relative group w-full overflow-hidden rounded-2xl bg-indigo-600 px-4 py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-indigo-500/20 hover:bg-indigo-500 transition-all active:scale-[0.98]">
                        <span class="relative z-10">Sign In</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-400 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">
                Secure Enterprise Access
            </p>
        </div>
    </div>
</div>

<style>
    /* Animasi tambahan untuk hiasan background */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>