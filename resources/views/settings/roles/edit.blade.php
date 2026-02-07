@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
            <a href="{{ route('admin.roles.index') }}" class="hover:text-indigo-600 transition-colors">Roles & Permissions</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-slate-900 font-medium">Edit Role</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Modify Role: {{ $role->name }}</h1>
        <p class="mt-1 text-slate-500">Update role details and adjust assigned permissions.</p>
    </div>

    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST" class="animate-fade-in-up">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-indigo-500"></i> Role Information
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Role Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" value="{{ old('name', $role->name) }}" required {{ $role->name == 'super_admin' ? 'readonly' : '' }}>
                    @if($role->name == 'super_admin')
                        <p class="text-xs text-amber-600 mt-1"><i class="fas fa-lock"></i> Super Admin name cannot be changed.</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Guard Name</label>
                    <input type="text" name="guard_name" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm text-slate-500 cursor-not-allowed" value="{{ $role->guard_name }}" readonly>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
             <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-key text-indigo-500"></i> Permissions
                </h3>
                <button type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-800" onclick="document.querySelectorAll('input[type=checkbox]').forEach(el => el.checked = true);">Select All</button>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($permissions as $group => $perms)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <h4 class="text-slate-800 font-bold mb-3 pb-2 border-b border-slate-200 capitalize text-sm">{{ str_replace('_', ' ', $group) }}</h4>
                        <div class="space-y-2">
                            @foreach($perms as $perm)
                            <label class="flex items-center space-x-3 cursor-pointer group hover:bg-white p-1 rounded transition-colors">
                                <div class="relative flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="peer h-4 w-4 cursor-pointer appearance-none rounded border border-slate-300 shadow-sm checked:border-indigo-500 checked:bg-indigo-500 hover:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition-all duration-200" {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                    <i class="fas fa-check text-white text-[10px] absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-200 pointer-events-none"></i>
                                </div>
                                <span class="text-slate-600 text-sm group-hover:text-slate-900 transition-colors select-none capitalize">{{ str_replace(['_', '-'], ' ', $perm->name) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.roles.index') }}" class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">Cancel</a>
            <button type="submit" class="px-8 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </form>
@endsection
