<aside 
    class="fixed top-0 left-0 z-40 h-screen transition-all duration-300 bg-white border-r border-slate-200 flex flex-col shadow-xl shadow-slate-200/50"
    :class="{ 
        'w-72': !sidebarCollapsed || isMobile,
        'w-20': sidebarCollapsed && !isMobile,
        '-translate-x-full': isMobile && !sidebarOpen,
        'translate-x-0': !isMobile || sidebarOpen
    }"
>
    <!-- Sidebar Header -->
    <div class="h-20 flex items-center bg-white border-b border-slate-100 sticky top-0 z-10 transition-all duration-300" :class="(!sidebarCollapsed || isMobile) ? 'pl-8' : 'justify-center'">
        <a class="flex items-center gap-4 group overflow-hidden" href="{{ route('dashboard') }}">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex-shrink-0 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-cube text-white text-lg"></i>
            </div>
            <div class="flex flex-col transition-opacity duration-300" x-show="!sidebarCollapsed || isMobile">
                <span class="text-lg font-bold text-slate-800 tracking-tight whitespace-nowrap group-hover:text-indigo-600 transition-colors">Procurement</span>
                <span class="text-[0.65rem] text-slate-400 uppercase tracking-[0.2em] font-bold whitespace-nowrap">System Enterprise</span>
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1 scrollbar-hide">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-chart-pie w-6 text-center text-lg {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Dashboard</span>
        </a>

        <!-- OPERATIONAL -->
        @role('super_admin|project_manager|auditor|vendor|procurement')
        <div class="mt-8 mb-3 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-show="!sidebarCollapsed || isMobile">
            Operational
        </div>
        <div class="my-4 border-b border-slate-100" x-show="sidebarCollapsed && !isMobile"></div>
        
        @role('super_admin|project_manager|auditor')
        <a href="{{ route('projects.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('projects.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-folder-open w-6 text-center text-lg {{ request()->routeIs('projects.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Projects</span>
        </a>
        @endrole
        
        @role('super_admin|procurement|project_manager|auditor')
        <a href="{{ route('vendors.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('vendors.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-store w-6 text-center text-lg {{ request()->routeIs('vendors.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Vendors</span>
        </a>
        @endrole

        @role('super_admin|procurement|finance|vendor|project_manager|auditor')
        <a href="{{ route('contracts.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('contracts.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-file-contract w-6 text-center text-lg {{ request()->routeIs('contracts.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Contracts</span>
        </a>
        @endrole
        @endrole

        <!-- PROCUREMENT -->
        @role('super_admin|procurement')
        <div class="mt-8 mb-3 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-show="!sidebarCollapsed || isMobile">
            Sourcing
        </div>
        <div class="my-4 border-b border-slate-100" x-show="sidebarCollapsed && !isMobile"></div>

        <div x-data="{ open: {{ request()->routeIs('procurement.*') ? 'true' : 'false' }} }">
            <button @click="open = !open; if(sidebarCollapsed && !isMobile) $dispatch('toggle-sidebar')" 
                    class="w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all duration-200 group text-slate-500 hover:bg-slate-50 hover:text-slate-900"
            >
                <div class="flex items-center">
                    <i class="fas fa-shopping-cart w-6 text-center text-lg text-slate-400 group-hover:text-indigo-500"></i>
                    <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Procurement</span>
                </div>
                <i class="fas fa-chevron-down text-xs transition-transform duration-300 text-slate-400" 
                   :class="{'rotate-180': open}" 
                   x-show="!sidebarCollapsed || isMobile"></i>
            </button>
            <div x-show="open && (!sidebarCollapsed || isMobile)" 
                 x-collapse
                 class="pl-10 pr-2 mt-1 space-y-1">
                <a href="{{ route('procurement.rfq.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('procurement.rfq.*') ? 'text-indigo-600 bg-indigo-50 font-medium' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">RFQ Manager</a>
                <a href="{{ route('procurement.suppliers.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('procurement.suppliers.*') ? 'text-indigo-600 bg-indigo-50 font-medium' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">Supplier Relations</a>
            </div>
        </div>
        @endrole

        <!-- FINANCE -->
        @role('super_admin|finance')
        <div class="mt-8 mb-3 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-show="!sidebarCollapsed || isMobile">
            Finance
        </div>
        <div class="my-4 border-b border-slate-100" x-show="sidebarCollapsed && !isMobile"></div>

        <a href="{{ route('invoices.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('invoices.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-receipt w-6 text-center text-lg {{ request()->routeIs('invoices.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Invoices</span>
        </a>
        @endrole

        <!-- SYSTEM -->
        @role('super_admin')
        <div class="mt-8 mb-3 px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-show="!sidebarCollapsed || isMobile">
            System
        </div>
        <div class="my-4 border-b border-slate-100" x-show="sidebarCollapsed && !isMobile"></div>

        <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-users-cog w-6 text-center text-lg {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Users</span>
        </a>
        <a href="{{ route('admin.roles.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.roles.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-user-shield w-6 text-center text-lg {{ request()->routeIs('admin.roles.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Roles & Permissions</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
            <i class="fas fa-sliders-h w-6 text-center text-lg {{ request()->routeIs('admin.settings.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"></i>
            <span class="ml-3 font-semibold whitespace-nowrap" x-show="!sidebarCollapsed || isMobile">Settings</span>
        </a>
        @endrole

    </div>

    <!-- Sidebar Footer -->
    <div class="sticky bottom-0 border-t border-slate-100 bg-slate-50 p-4">
        <div class="flex items-center gap-3 transition-all duration-300" :class="sidebarCollapsed && !isMobile ? 'justify-center' : ''">
            <div class="relative group">
                <div class="w-10 h-10 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-indigo-600 font-bold shadow-sm">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"></div>
            </div>
            
            <div class="flex-1 min-w-0 overflow-hidden" x-show="!sidebarCollapsed || isMobile">
                <p class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-slate-500 uppercase tracking-wider truncate font-semibold">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" x-show="!sidebarCollapsed || isMobile">
                @csrf
                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Sign Out">
                    <i class="fas fa-power-off"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<style>
    /* Hide scrollbar for Chrome, Safari and Opera */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    /* Hide scrollbar for IE, Edge and Firefox */
    .scrollbar-hide {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
