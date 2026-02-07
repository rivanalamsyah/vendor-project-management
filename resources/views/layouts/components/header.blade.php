<header class="h-20 bg-white border-b border-slate-200/60 fixed top-0 right-0 left-0 z-30 px-6 sm:px-8 flex items-center justify-between glass-effect" 
    :style="sidebarCollapsed && !isMobile ? 'left: 5rem' : (isMobile ? 'left: 0' : 'left: 18rem')">
    <div class="flex items-center gap-4">
        <button @click="toggleSidebar()" class="p-2 -ml-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors lg:hidden">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <h2 class="text-xl font-bold text-slate-800 hidden sm:block tracking-tight">
            @yield('title', 'Dashboard')
        </h2>
    </div>

    <div class="flex items-center gap-2 sm:gap-4">
        <!-- Search (Hidden on mobile) -->
        <div class="hidden md:flex items-center bg-slate-100 rounded-xl px-4 py-2.5 w-64 border border-transparent focus-within:border-indigo-500/50 focus-within:bg-white focus-within:ring-4 focus-within:ring-indigo-500/10 transition-all">
            <i class="fas fa-search text-slate-400"></i>
            <input type="text" class="bg-transparent border-none text-sm text-slate-600 placeholder-slate-400 focus:ring-0 w-full ml-3" placeholder="Search anything...">
        </div>

        <!-- Notifications -->
        <button class="relative p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all">
            <i class="far fa-bell text-xl"></i>
            @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                <span class="absolute top-2 right-2.5 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
            @endif
        </button>
        
        <!-- User Menu -->
        <div class="relative pl-2" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open" class="flex items-center gap-3 hover:bg-slate-50 rounded-xl p-1.5 transition-colors border border-transparent hover:border-slate-200">
                <div class="w-9 h-9 rounded-full bg-slate-200 overflow-hidden ring-2 ring-white shadow-sm">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'SA') }}&background=6366f1&color=fff&bold=true" class="w-full h-full object-cover" alt="Avatar">
                </div>
                <div class="hidden md:flex flex-col items-start mr-1">
                    <span class="text-sm font-bold text-slate-700 leading-tight">{{ Auth::user()->name ?? 'Guest' }}</span>
                    <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wide">{{ Auth::user()->roles->first()->name ?? 'User' }}</span>
                </div>
                <i class="fas fa-chevron-down text-xs text-slate-400 hidden md:block transition-transform duration-200" :class="{'rotate-180': open}"></i>
            </button>

            <!-- Dropdown -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 divide-y divide-slate-50"
                 style="display: none;">
                
                <div class="px-4 py-3 md:hidden">
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                </div>

                <div class="py-1">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                        <i class="far fa-user w-4"></i> Profile Settings
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                        <i class="far fa-moon w-4"></i> Dark Mode
                    </a>
                </div>
                
                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-rose-500 hover:bg-rose-50 transition-colors font-medium">
                            <i class="fas fa-sign-out-alt w-4"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    .glass-effect {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
    }
</style>
