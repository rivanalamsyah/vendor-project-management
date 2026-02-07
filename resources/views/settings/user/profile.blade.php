@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">User Profile</h1>
        <p class="mt-1 text-slate-500">Manage your personal information and security settings.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Profile Card --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden text-center p-8 animate-fade-in-up">
                <div class="relative w-32 h-32 mx-auto mb-6">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=6366f1&color=fff&size=128" 
                         alt="Profile" class="w-full h-full rounded-full border-4 border-slate-100 shadow-lg object-cover">
                    <button class="absolute bottom-0 right-0 bg-slate-800 hover:bg-slate-900 text-white p-2.5 rounded-full border-4 border-white shadow-sm transition-all transform hover:scale-105">
                        <i class="fas fa-camera text-sm"></i>
                    </button>
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ Auth::user()->name ?? 'Administrator' }}</h2>
                <p class="text-slate-500 text-sm mt-1 font-medium">{{ Auth::user()->role->name ?? 'Super Admin' }}</p>
                
                <div class="mt-6 flex justify-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                        <i class="fas fa-check-circle mr-1"></i> Active
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                        <i class="fas fa-shield-alt mr-1"></i> Verified
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm uppercase tracking-wider">Quick Stats</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <div class="flex justify-between items-center p-4 hover:bg-slate-50 transition-colors">
                        <span class="text-slate-500 text-sm">Member Since</span>
                        <span class="text-slate-900 text-sm font-semibold">Jan 2024</span>
                    </div>
                     <div class="flex justify-between items-center p-4 hover:bg-slate-50 transition-colors">
                        <span class="text-slate-500 text-sm">Last Login</span>
                        <span class="text-slate-900 text-sm font-semibold">2 mins ago</span>
                    </div>
                     <div class="flex justify-between items-center p-4 hover:bg-slate-50 transition-colors">
                        <span class="text-slate-500 text-sm">Projects Managed</span>
                        <span class="text-slate-900 text-sm font-semibold">12</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Edit Form --}}
        <div class="col-span-2 space-y-8 animate-fade-in-up delay-200">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-user-cog text-indigo-500"></i> Personal Information
                    </h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                         <input type="text" value="{{ Auth::user()->name ?? 'Administrator' }}" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                    </div>
                    <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                         <input type="email" value="{{ Auth::user()->email ?? 'admin@example.com' }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm text-slate-500 cursor-not-allowed" disabled>
                         <p class="text-[10px] text-slate-400 mt-1 italic"><i class="fas fa-info-circle"></i> Email cannot be changed here. Contact support.</p>
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Phone Number</label>
                         <input type="text" value="+62 812 3456 7890" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                    </div>
                     <div>
                         <label class="block text-sm font-medium text-slate-700 mb-1.5">Department</label>
                         <input type="text" value="IT Department" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                    </div>
                     <div class="col-span-2">
                          <label class="block text-sm font-medium text-slate-700 mb-1.5">Bio</label>
                          <textarea class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" rows="3">Senior Project Manager with 10+ years of experience in cloud infrastructure.</textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 text-right">
                    <button class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm">Save Changes</button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-lock text-indigo-500"></i> Security
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                        <div>
                            <h4 class="text-slate-800 font-bold text-sm">Change Password</h4>
                            <p class="text-xs text-slate-500 mt-1">Update your account password regularly.</p>
                        </div>
                        <button class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-100 hover:text-indigo-600 transition-all">Update</button>
                    </div>
                    <div class="flex items-center justify-between p-4 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                         <div>
                            <h4 class="text-slate-800 font-bold text-sm">Two-Factor Authentication</h4>
                            <p class="text-xs text-slate-500 mt-1">Add an extra layer of security to your account.</p>
                        </div>
                          <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
