@extends('layouts.guest')
@section('title', 'Register Vendor')
@section('subtitle', 'Join our procurement network today')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-2 gap-4">
             <!-- First Name -->
            <div class="space-y-1.5">
                <label for="first_name" class="text-sm font-semibold text-slate-700">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required 
                    class="block w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="John">
                @error('first_name') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Last Name -->
            <div class="space-y-1.5">
                <label for="last_name" class="text-sm font-semibold text-slate-700">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required 
                    class="block w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="Doe">
                @error('last_name') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Company Name -->
        <div class="space-y-1.5">
            <label for="company_name" class="text-sm font-semibold text-slate-700">Company Name</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-building"></i>
                </div>
                <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}" required 
                    class="block w-full pl-10 pr-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="Acme Inc">
            </div>
            @error('company_name') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
        </div>

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="text-sm font-semibold text-slate-700">Email Address</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-envelope"></i>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                    class="block w-full pl-10 pr-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="name@company.com">
            </div>
            @error('email') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div class="space-y-1.5" x-data="{ show: false }">
            <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-lock"></i>
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password"
                    class="block w-full pl-10 pr-10 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="Create a strong password">
                <button type="button" @click="show = !show" 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors">
                    <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
             <p class="text-[10px] text-slate-500">Min. 8 characters, mixed case & symbols.</p>
            @error('password') <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p> @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
            <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Confirm Password</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-lock-open"></i>
                </div>
                <input id="password_confirmation" type="password" name="password_confirmation" required 
                    class="block w-full pl-10 pr-3 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm shadow-sm hover:border-slate-400" placeholder="Repeat password">
            </div>
        </div>

        <!-- Terms -->
        <div class="flex items-start pt-2">
            <input id="terms" type="checkbox" name="terms" required 
                class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/20 transition-colors cursor-pointer">
            <label for="terms" class="ml-2 block text-sm text-slate-600 cursor-pointer">
                I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors">Terms of Service</a> and <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors">Privacy Policy</a>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-500/30 text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
            Create Account
            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
        </button>
        
        <!-- Registration Link -->
        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors group">
                <i class="fas fa-arrow-left mr-2 text-xs text-slate-400 group-hover:text-indigo-500 group-hover:-translate-x-0.5 transition-all"></i>
                Already have an account? Sign in
            </a>
        </div>
    </form>
@endsection
