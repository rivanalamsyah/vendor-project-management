@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">System Settings</h1>
        <p class="mt-1 text-slate-500">Configure global application preferences.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {{-- Settings Sidebar --}}
        <div class="col-span-1 space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-medium border border-indigo-100 transition-colors shadow-sm">
                <i class="fas fa-sliders-h w-5"></i> General
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-white hover:text-indigo-600 hover:shadow-sm rounded-xl transition-all font-medium border border-transparent hover:border-slate-200">
                <i class="fas fa-envelope w-5 text-slate-400 group-hover:text-indigo-500"></i> Email & SMTP
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-white hover:text-indigo-600 hover:shadow-sm rounded-xl transition-all font-medium border border-transparent hover:border-slate-200">
                <i class="fas fa-bell w-5 text-slate-400 group-hover:text-indigo-500"></i> Notifications
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-white hover:text-indigo-600 hover:shadow-sm rounded-xl transition-all font-medium border border-transparent hover:border-slate-200">
                <i class="fas fa-lock w-5 text-slate-400 group-hover:text-indigo-500"></i> Security & Access
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-white hover:text-indigo-600 hover:shadow-sm rounded-xl transition-all font-medium border border-transparent hover:border-slate-200">
                <i class="fas fa-database w-5 text-slate-400 group-hover:text-indigo-500"></i> Backup & Data
            </a>
        </div>

        {{-- Main Settings Content --}}
        <div class="col-span-3 space-y-6">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                
                {{-- Application Info --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800">Application Information</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Application Name</label>
                            <input type="text" name="app_name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm" value="ProcurePro System">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Support Email</label>
                            <input type="email" name="support_email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm" value="admin@procurepro.com">
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Default Timezone</label>
                            <div class="relative">
                                <select name="timezone" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm appearance-none">
                                    <option value="Asia/Jakarta" selected>Asia/Jakarta (GMT+7)</option>
                                    <option value="UTC">UTC</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Default Currency</label>
                            <div class="relative">
                                <select name="currency" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm appearance-none">
                                    <option value="USD">USD ($)</option>
                                    <option value="IDR" selected>IDR (Rp)</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Branding --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800">Branding & Appearance</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-500/20 ring-4 ring-indigo-50">
                                <i class="fas fa-cube text-3xl"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-bold mb-1">Company Logo</h4>
                                <p class="text-xs text-slate-500 mb-3">Recommended size 512x512px. PNG or SVG.</p>
                                <button type="button" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">Upload New Logo</button>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-800 mb-3">System Access</label>
                            <label class="flex items-center gap-3 cursor-pointer group p-3 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                                 <div class="relative inline-block w-11 h-6 align-middle select-none transition duration-200 ease-in flex-shrink-0">
                                    <input type="checkbox" name="maintenance" class="peer absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-slate-300 checked:right-0 checked:border-emerald-500 checked:bg-emerald-500 transition-all duration-300"/>
                                    <div class="block overflow-hidden h-6 rounded-full bg-slate-200 peer-checked:bg-emerald-200 transition-colors duration-300"></div>
                                </div>
                                <div>
                                    <span class="block text-slate-900 font-medium text-sm">Maintenance Mode</span>
                                    <span class="text-slate-500 text-xs">Enable maintenance mode (only admins can access)</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-bold text-sm shadow-sm" onclick="window.location.reload()">Discard Changes</button>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm">Save Configuration</button>
                </div>
            </form>
        </div>
    </div>
@endsection
