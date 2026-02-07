@extends('layouts.app')

@section('title', 'Email Settings')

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
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold border border-indigo-100 transition-all text-sm">
                <i class="fas fa-envelope w-4"></i> Email & SMTP
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-bell w-4"></i> Notifications
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-lg transition-all text-sm font-medium">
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
                        <i class="fas fa-server text-indigo-500"></i> SMTP Configuration
                    </h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Mail Driver</label>
                        <div class="relative">
                            <select class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                <option value="smtp" selected>SMTP</option>
                                <option value="mailgun">Mailgun</option>
                                <option value="ses">Amazon SES</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Host</label>
                         <input type="text" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="smtp.mailtrap.io">
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Port</label>
                         <input type="text" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="2525">
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Encryption</label>
                        <div class="relative">
                            <select class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                                <option value="tls" selected>TLS</option>
                                <option value="ssl">SSL</option>
                                <option value="none">None</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
                         <input type="text" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="**********">
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                         <input type="password" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="**********">
                    </div>
                </div>
            </div>

             <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-address-card text-indigo-500"></i> Sender Identity
                    </h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">From Address</label>
                         <input type="email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="no-reply@procurepro.com">
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">From Name</label>
                         <input type="text" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="ProcurePro System">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">Send Test Email</button>
                <button class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Configuration
                </button>
            </div>
        </div>
    </div>
@endsection
