@extends('layouts.app')

@section('title', 'Notification Settings')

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
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold border border-indigo-100 transition-all text-sm">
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
                        <i class="fas fa-bell text-indigo-500"></i> Event Notifications
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="grid grid-cols-6 gap-4 border-b border-slate-100 pb-2 mb-2 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <div class="col-span-4 pl-2">Event Name</div>
                            <div class="col-span-1 text-center">Email</div>
                            <div class="col-span-1 text-center">In-App</div>
                        </div>
                        
                        @foreach([
                            'New User Registration' => ['App\Notifications\NewUserRegistered', true, true, 'fas fa-user-plus text-indigo-500'],
                            'New Vendor Application' => ['App\Notifications\VendorApplicationSubmitted', true, false, 'fas fa-store text-emerald-500'],
                            'RFQ Published' => ['App\Notifications\RfqPublished', true, true, 'fas fa-bullhorn text-amber-500'],
                            'Bid Received' => ['App\Notifications\BidReceived', true, false, 'fas fa-gavel text-rose-500'],
                            'Invoice Created' => ['App\Notifications\InvoiceCreated', true, true, 'fas fa-file-invoice-dollar text-blue-500'],
                        ] as $event => $settings)
                        <div class="grid grid-cols-6 gap-4 items-center p-3 hover:bg-slate-50 rounded-xl transition-colors">
                            <div class="col-span-4 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center shadow-sm">
                                    <i class="{{ $settings[3] }}"></i>
                                </div>
                                <div>
                                    <h4 class="text-slate-800 font-semibold text-sm">{{ $event }}</h4>
                                    <code class="text-xs text-slate-400">{{ $settings[0] }}</code>
                                </div>
                            </div>
                            <div class="col-span-1 flex justify-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" {{ $settings[1] ? 'checked' : '' }}>
                                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                            <div class="col-span-1 flex justify-center">
                                 <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" {{ $settings[2] ? 'checked' : '' }}>
                                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                        @endforeach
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
