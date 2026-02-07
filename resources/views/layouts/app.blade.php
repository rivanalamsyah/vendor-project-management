<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'Procurement System') - Procurement</title>
    <meta name="description" content="@yield('meta_description', 'ProcurePro is a comprehensive vendor management and procurement system designed to streamline your supply chain operations.')">
    <meta name="keywords" content="@yield('meta_keywords', 'procurement, vendor management, rfq, invoicing, contract management, supply chain')">
    <meta name="author" content="ProcurePro Team">
    <meta name="robots" content="index, follow">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Procurement System') - ProcurePro">
    <meta property="og:description" content="@yield('meta_description', 'Streamline your vendor management and procurement processes with ProcurePro.')">
    <meta property="og:image" content="{{ asset('favicon.svg') }}">

    {{-- Twitter --}}
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Procurement System') - ProcurePro">
    <meta property="twitter:description" content="@yield('meta_description', 'Streamline your vendor management and procurement processes with ProcurePro.')">
    <meta property="twitter:image" content="{{ asset('favicon.svg') }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 antialiased" 
      x-data="{ 
        sidebarOpen: window.innerWidth > 1024, 
        sidebarCollapsed: false,
        isMobile: window.innerWidth <= 1024,
        toggleSidebar() {
            if (this.isMobile) {
                this.sidebarOpen = !this.sidebarOpen;
            } else {
                this.sidebarCollapsed = !this.sidebarCollapsed;
            }
        }
      }"
      @resize.window="isMobile = window.innerWidth <= 1024; if (!isMobile) sidebarOpen = true"
      :class="{ 'sidebar-collapsed': sidebarCollapsed, 'sidebar-mobile-hidden': isMobile && !sidebarOpen }">
    
    {{-- Sidebar --}}
    @include('layouts.components.sidebar')

    {{-- Mobile Overlay --}}
    <div x-show="isMobile && sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[950]"
         style="display: none;"></div>

    {{-- Main Content --}}
    <div class="main-content" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
        
        {{-- Topbar --}}
        @include('layouts.components.header')

        {{-- Page Content --}}
        <main class="dashboard-container">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="py-10 border-t border-slate-200/60 text-center text-sm text-slate-400">
            <p>&copy; 2026 Vendor Project Management by Rivan Alamsyah. All rights reserved.</p>
        </footer>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
