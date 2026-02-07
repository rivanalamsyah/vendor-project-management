<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    {{-- SEO Meta Tags --}}
    <meta name="description" content="@yield('meta_description', 'ProcurePro - Secure Login')">
    <meta name="author" content="ProcurePro Team">
    <meta name="robots" content="noindex, nofollow">
    
    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-600 antialiased font-sans min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 relative selection:bg-indigo-500 selection:text-white overflow-y-auto">

    <!-- Background Pattern (Optional) -->
    <div class="fixed inset-0 -z-10 h-full w-full bg-white [background:radial-gradient(125%_125%_at_50%_10%,#fff_40%,#6366f1_100%)] opacity-20"></div>

    <!-- Main Content Container -->
    <div class="w-full max-w-lg mx-auto transition-all duration-300">

        <!-- Card -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden fade-in-up">
            <!-- Header Text -->
            <div class="px-8 pt-8 pb-4 text-center border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">@yield('title')</h2>
                <p class="text-slate-500 text-sm">@yield('subtitle')</p>
            </div>

            <!-- Form Content -->
            <div class="p-6 sm:p-8 bg-white">
                @yield('content')
            </div>
        </div>
        
        <!-- Footer -->
        <p class="text-center text-xs text-slate-400 mt-8 fade-in">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>

    <style>
        .fade-in-down { animation: fadeInDown 0.6s ease-out; }
        .fade-in-up { animation: fadeInUp 0.6s ease-out; }
        .fade-in { animation: fadeIn 0.8s ease-out; }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</body>
</html>
