@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('subtitle', 'Recover your account access')

@section('content')
    <div class="mb-6 text-sm text-slate-600 text-center leading-relaxed">
        Enter the email address associated with your account and we will send you a secure password reset link.
    </div>

    @if (session('status'))
        <div class="mb-6 p-3 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 text-sm font-medium text-center flex items-center justify-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="text-sm font-semibold text-slate-700">Email Address</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-envelope"></i>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                    class="block w-full pl-10 pr-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400"
                    placeholder="name@company.com">
            </div>
            @error('email')
                <p class="text-xs text-rose-500 mt-1 font-medium flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-500/30 text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
            Send Reset Link
            <i class="fas fa-paper-plane ml-2 group-hover:translate-x-1 transition-transform"></i>
        </button>
        
        <!-- Back Link -->
        <div class="text-center mt-4">
             <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors group">
                <i class="fas fa-arrow-left mr-2 text-xs group-hover:-translate-x-1 transition-transform"></i>
                Back to Login
            </a>
        </div>
    </form>
@endsection
