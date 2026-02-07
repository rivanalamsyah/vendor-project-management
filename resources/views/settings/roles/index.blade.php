@extends('layouts.app')

@section('title', 'RBAC & Permissions')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">RBAC & Permissions</h1>
            <p class="mt-1 text-slate-500">Manage Role-Based Access Control (RBAC) and granular system permissions.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <a href="{{ route('admin.roles.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> Create New Role
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Role Name</th>
                        <th class="px-6 py-4 tracking-wider">Guard</th>
                        <th class="px-6 py-4 tracking-wider">Users Count</th>
                        <th class="px-6 py-4 tracking-wider">Permissions Overview</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                        <th class="px-6 py-4 tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($roles as $role)
                    <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <strong class="text-slate-900 text-base">{{ $role->name }}</strong>
                        </td>
                        <td class="px-6 py-4">
                            <code class="px-2 py-1 bg-slate-100 rounded text-xs text-indigo-600 font-mono border border-slate-200 font-bold">{{ $role->guard_name }}</code>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-slate-600">
                                <i class="fas fa-user-friends text-slate-400"></i>
                                <span class="font-medium">{{ $role->users_count }} users</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $role->permissions->count() }} Permissions
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($role->name == 'super_admin')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                    <i class="fas fa-shield-alt text-xs"></i> System Protected
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-300 hover:text-indigo-600 hover:bg-slate-50 transition-all cursor-not-allowed" disabled title="Permissions (View Only)">
                                    <i class="fas fa-key"></i>
                                </button>
                                <a href="{{ route('admin.roles.edit', $role->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-slate-50 transition-all {{ $role->name == 'super_admin' ? 'cursor-not-allowed opacity-50 pointer-events-none' : '' }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($role->name !== 'super_admin')
                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
         <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
             {{ $roles->links() }}
        </div>
    </div>
@endsection
