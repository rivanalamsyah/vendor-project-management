@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition-colors">User Management</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit User</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit User: {{ $user->name }}</h1>
        <p class="mt-1 text-slate-500">Update account details and permissions.</p>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="max-w-4xl">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up">
             <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-user-edit text-indigo-500"></i> Account Details
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                     <label class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                     <input type="text" name="name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $user->name }}" required>
                </div>
                <div>
                     <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                     <input type="email" name="email" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ $user->email }}" required>
                </div>
            </div>
            <div class="px-6 pb-6 pt-0 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                     <label class="block text-sm font-medium text-slate-700 mb-1.5">Change Password <span class="text-xs text-slate-400 font-normal">(Leave blank to keep current)</span></label>
                     <input type="password" name="password" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="New Password">
                </div>
                <div>
                     <label class="block text-sm font-medium text-slate-700 mb-1.5">Confirm New Password</label>
                     <input type="password" name="password_confirmation" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" placeholder="Confirm Password">
                </div>
            </div>
        </div>

         <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-100 mt-6">
             <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-indigo-500"></i> Role & Access
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Role <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="role" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none" required>
                             {{-- Assuming roles are handled via string for now based on previous view, though Spatie usually uses ID or name. keeping previous logic --}}
                            <option value="">Select Role</option>
                            <option value="super_admin" {{ (old('role', $user->role->name ?? $user->getRoleNames()->first() ?? '') == 'super_admin') ? 'selected' : '' }}>Super Admin</option>
                            <option value="project_manager" {{ (old('role', $user->role->name ?? $user->getRoleNames()->first() ?? '') == 'project_manager') ? 'selected' : '' }}>Project Manager</option>
                            <option value="finance_manager" {{ (old('role', $user->role->name ?? $user->getRoleNames()->first() ?? '') == 'finance_manager') ? 'selected' : '' }}>Finance Manager</option>
                            <option value="procurement_officer" {{ (old('role', $user->role->name ?? $user->getRoleNames()->first() ?? '') == 'procurement_officer') ? 'selected' : '' }}>Procurement Officer</option>
                            <option value="user" {{ (old('role', $user->role->name ?? $user->getRoleNames()->first() ?? '') == 'user') ? 'selected' : '' }}>User</option>
                        </select>
                         <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Account Status</label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors appearance-none">
                            <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">Cancel</a>
            <button type="submit" class="px-8 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </form>
@endsection
