@extends('layouts.app')

@section('title', 'API Settings')

@section('content')
     <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">System Settings</h1>
        <p class="mt-1 text-slate-500">Configure global application preferences and integrations.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
         {{-- Settings Sidebar --}}
        <div class="col-span-1 space-y-1">
            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-sliders-h w-4"></i> General
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-envelope w-4"></i> Email & SMTP
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-bell w-4"></i> Notifications
            </a>
             <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold border border-indigo-100 transition-all text-sm">
                <i class="fas fa-shield-alt w-4"></i> Security & Access
            </a>
             <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-database w-4"></i> Backup & Data
            </a>
        </div>

         {{-- Main Settings Content --}}
        <div class="col-span-3 space-y-6 animate-fade-in-up">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-key text-indigo-500"></i> API Token Configuration
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                         <label class="block text-sm font-medium text-slate-700 mb-2">API Access</label>
                        <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100">
                             <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="api_enabled" class="sr-only peer" checked>
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                            <span class="text-slate-600 text-sm font-medium">Enable API Access for External Vendors</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Token Expiration (Days)</label>
                         <input type="number" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="30">
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                        <div class="bg-slate-50 px-4 py-3 border-b border-slate-100 flex justify-between items-center">
                            <h4 class="text-slate-700 text-sm font-bold">Active Tokens</h4>
                             <button class="text-xs px-2 py-1 bg-indigo-50 text-indigo-600 rounded hover:bg-indigo-100 font-bold transition-all">
                                <i class="fas fa-plus mr-1"></i> Generate New
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead>
                                    <tr class="bg-slate-50/50 text-xs text-slate-400 uppercase">
                                        <th class="px-4 py-2 font-semibold">Token Name</th>
                                        <th class="px-4 py-2 font-semibold">Last Used</th>
                                        <th class="px-4 py-2 font-semibold text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-800">Mobile App API</td>
                                        <td class="px-4 py-3 text-slate-500">2 hours ago</td>
                                        <td class="px-4 py-3 text-right">
                                            <button class="text-rose-500 hover:text-rose-700 font-medium text-xs">Revoke</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-800">Vendor Portal Integration</td>
                                        <td class="px-4 py-3 text-slate-500">Just now</td>
                                        <td class="px-4 py-3 text-right">
                                            <button class="text-rose-500 hover:text-rose-700 font-medium text-xs">Revoke</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">Discard Changes</button>
                <button class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Configuration
                </button>
            </div>
        </div>
    </div>
@endsection
