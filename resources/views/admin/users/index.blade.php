@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <div class="flex flex-col gap-6 mb-8 sm:flex-row sm:items-center justify-between">
        <div class="animate-fade-in-up">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">User Management</h1>
            <p class="mt-1 text-slate-500">Manage system access, roles, and permissions.</p>
        </div>
        <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
            <div class="relative group">
                <input type="text" placeholder="Search Users..." class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            <div class="flex rounded-xl bg-slate-100 p-1 border border-slate-200">
                <button class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-white text-slate-900 shadow-sm">All</button>
                <button class="px-3 py-1.5 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-900 transition-colors">Active</button>
                <button class="px-3 py-1.5 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-900 transition-colors">Inactive</button>
            </div>
            <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-medium text-sm flex items-center gap-2">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-in-up delay-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">User</th>
                        <th class="px-6 py-4 tracking-wider">Email</th>
                        <th class="px-6 py-4 tracking-wider">Role</th>
                        <th class="px-6 py-4 tracking-wider">Status</th>
                        <th class="px-6 py-4 tracking-wider">Last Active</th>
                        <th class="px-6 py-4 tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-sm">
                                    {{ substr($user->name, 0, 1) }}{{ substr(strrchr($user->name, ' '), 1, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-900">{{ $user->name }}</span>
                                    <span class="text-xs text-slate-400">ID: #{{ $user->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100 capitalize">
                                {{ ucfirst($user->roles->first()->name ?? 'User') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if(($user->status ?? 'active') === 'active')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-xs">
                            {{ $user->updated_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4 text-right">
                             <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="Edit">
                                     <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg {{ ($user->status ?? 'active') === 'active' ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50' : 'text-slate-400 hover:text-emerald-600 hover:bg-emerald-50' }} transition-all" title="Toggle Status">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                             <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-users text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-lg font-medium text-slate-900">No users found</p>
                                <p class="text-sm">Try adjusting your search criteria.</p>
                             </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
         <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
           {{ $users->links() }}
        </div>
    </div>
@endsection
