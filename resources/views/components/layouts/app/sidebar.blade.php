<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
        </style>
    </head>
    <body class="min-h-screen bg-[#F9FAFB] text-[#1F2937] antialiased" x-data="{ sidebarOpen: false }">
        
        <div class="h-screen flex overflow-hidden">
            
            <div x-show="sidebarOpen" 
                 x-transition:opacity
                 class="fixed inset-0 z-40 flex md:hidden bg-black/20" 
                 @click="sidebarOpen = false">
            </div>

            <aside 
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0F172A] text-white flex flex-col h-full transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex-shrink-0">
                
                <div class="p-7">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-emerald-600 rounded flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight uppercase">FinTrack</span>
                    </div>
                </div>

                <nav class="flex-1 px-4 space-y-1 mt-2 overflow-y-auto custom-scrollbar">
                    <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Menu Utama</p>
                    
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="text-sm font-medium">Ringkasan</span>
                    </a>

                    <a href="/income" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('income*') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <span class="text-sm font-medium">Pemasukan</span>
                    </a>

                    <a href="/expense" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('expense*') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path></svg>
                        <span class="text-sm font-medium">Pengeluaran</span>
                    </a>
                </nav>

                <div class="p-4 border-t border-slate-800">
                    <div class="flex items-center space-x-3 p-2 rounded-lg">
                        <img class="h-8 w-8 rounded bg-slate-700" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'U') }}&background=1e293b&color=fff" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'User' }}</p>
                            <a href="/logout" class="text-[10px] text-slate-500 hover:text-rose-400 font-bold uppercase transition-colors">Sign Out</a>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="flex-1 flex flex-col h-full overflow-hidden bg-[#F9FAFB]">
                
                <header class="h-14 bg-white border-b border-slate-200 flex md:hidden items-center justify-between px-4 flex-shrink-0">
                    <span class="font-bold text-[#0F172A] tracking-tighter">FINTRACK</span>
                    <button @click="sidebarOpen = true" class="p-2 text-slate-500 rounded-lg border border-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </header>

                <div class="flex-1 overflow-y-auto">
                    <div class="p-0 md:p-8">
                        <div class="max-w-full mx-auto">
                            {{ $slot ?? 'Content goes here' }}
                        </div>
                    </div>
                </div>
            </main>
        </div>

        @livewireScripts
    </body>
</html>