@extends('layouts.guest')
@section('title', 'Verify Email')
@section('subtitle', 'Action Required')

@section('content')
    <div class="mb-6 text-sm text-slate-600 text-center leading-relaxed">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-3 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 text-sm font-medium text-center flex items-center justify-center gap-2">
            <i class="fas fa-paper-plane"></i> A new verification link has been sent to your email.
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-500/30 text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                Resend Verification Email
                <i class="fas fa-envelope ml-2"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                Log Out
            </button>
        </form>
    </div>
@endsection
