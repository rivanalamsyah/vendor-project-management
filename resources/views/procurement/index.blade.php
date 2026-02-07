<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white gradient-text">Procurement Hub</h1>
        <p class="text-sm text-gray-400">Manage RFQs, Supplier Bids, and Procurement Analysis.</p>
    </x-slot>

    @section('page_actions')
        <a href="{{ route('procurement.rfq.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Create New RFQ
        </a>
    @endsection

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fade-in">
        <x-widgets.stats-card 
            title="Open RFQs" 
            value="8" 
            icon="folder-open" 
            color="indigo"
        />
        <x-widgets.stats-card 
            title="Pending Bids" 
            value="24" 
            icon="gavel" 
            color="amber"
        />
        <x-widgets.stats-card 
            title="Active Suppliers" 
            value="156" 
            icon="truck" 
            color="emerald"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent RFQs -->
        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h3 class="card-title">Recent RFQs</h3>
                <a href="{{ route('procurement.rfq.index') }}" class="text-sm text-primary hover:text-primary-hover">View All</a>
            </div>
            <div class="p-0">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-gray-800/50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3">Closing</th>
                            <th class="px-6 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/50">
                        <tr class="hover:bg-gray-800/30">
                            <td class="px-6 py-4 font-medium text-white">Office Equipment Q1</td>
                            <td class="px-6 py-4">In 2 days</td>
                            <td class="px-6 py-4 text-right"><span class="text-emerald-400">Open</span></td>
                        </tr>
                        <tr class="hover:bg-gray-800/30">
                            <td class="px-6 py-4 font-medium text-white">Server Rack Installation</td>
                            <td class="px-6 py-4">In 5 days</td>
                            <td class="px-6 py-4 text-right"><span class="text-amber-400">Reviewing</span></td>
                        </tr>
                        <tr class="hover:bg-gray-800/30">
                            <td class="px-6 py-4 font-medium text-white">Janitorial Services 2024</td>
                            <td class="px-6 py-4">Closed</td>
                            <td class="px-6 py-4 text-right"><span class="text-gray-500">Closed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Supplier Performance Quick View -->
        <div class="card p-6">
            <h3 class="card-title mb-4">Top Performing Suppliers</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold">A</div>
                        <div>
                            <p class="font-medium text-white">Acme Supplies</p>
                            <p class="text-xs text-gray-500">Electronics • 4.8/5.0</p>
                        </div>
                    </div>
                    <span class="text-emerald-400 font-bold">$45k</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center font-bold">T</div>
                        <div>
                            <p class="font-medium text-white">TechFlow Inc</p>
                            <p class="text-xs text-gray-500">IT Services • 4.6/5.0</p>
                        </div>
                    </div>
                    <span class="text-emerald-400 font-bold">$120k</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
