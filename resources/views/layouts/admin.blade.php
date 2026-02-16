<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Gym Naim')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Enhanced CSS with Animations (Dark Mode Removed) -->
    <style>
        :root {
            --gym-orange: #FF6B35;
            --gym-orange-dark: #E55A2B;
            --gym-orange-light: #FF8C5A;
            --gym-black: #0F0F0F;
            --gym-dark: #1A1A1A;
            --gym-gray: #2A2A2A;
            --gym-light: #F8F8F8;
            --gym-white: #FFFFFF;
            --gym-border: #E5E5E5;
            --gym-text-primary: #FFFFFF;
            --gym-text-secondary: #A0A0A0;
            --gym-shadow: rgba(0, 0, 0, 0.3);
            --gym-shadow-dark: rgba(0, 0, 0, 0.5);
        }

        /* Base Styles */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        body {
            background-color: var(--gym-black);
            color: var(--gym-text-primary);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
        }

        html {
            height: 100%;
        }

        /* Ensure images load properly */
        img {
            display: block;
            max-width: 100%;
            height: auto;
        }
        
        /* Enhanced Gym theme colors */
        .gym-orange { color: var(--gym-orange); }
        .gym-orange-bg { background-color: var(--gym-orange); }
        .gym-orange-dark-bg { background-color: var(--gym-orange-dark); }
        .gym-orange-light-bg { background-color: var(--gym-orange-light); }
        .gym-black-bg { background-color: var(--gym-black); }
        .gym-dark-bg { background-color: var(--gym-dark); }
        .gym-gray-bg { background-color: var(--gym-gray); }
        .gym-light-bg { background-color: var(--gym-light); }
        .gym-white-bg { background-color: var(--gym-white); }
        
        .gym-orange-hover:hover { background-color: var(--gym-orange-dark); }
        .gym-orange-text-hover:hover { color: var(--gym-orange-dark); }
        
        /* Enhanced Button styles */
        .gym-btn-primary {
            background-color: var(--gym-orange);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 14px var(--gym-shadow);
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .gym-btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .gym-btn-primary:hover::before {
            left: 100%;
        }
        
        .gym-btn-primary:hover {
            background-color: var(--gym-orange-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--gym-shadow-dark);
        }

        .gym-btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 4px 14px var(--gym-shadow);
        }
        
        .gym-btn-secondary {
            background-color: transparent;
            color: var(--gym-orange);
            border: 2px solid var(--gym-orange);
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px var(--gym-shadow);
            text-decoration: none;
            cursor: pointer;
        }
        
        .gym-btn-secondary:hover {
            background-color: var(--gym-orange);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--gym-shadow-dark);
        }

        .gym-btn-secondary:active {
            transform: translateY(0);
        }

        .gym-btn-sm {
            padding: 8px 16px;
            font-size: 0.875rem;
        }

        .gym-btn-danger {
            background-color: #dc2626;
            color: white;
        }

        .gym-btn-danger:hover {
            background-color: #b91c1c;
        }
        
        /* Enhanced Card styles */
        .gym-card {
            background-color: var(--gym-dark);
            border-radius: 16px;
            box-shadow: 0 4px 20px var(--gym-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: 1px solid var(--gym-gray);
        }
        
        .gym-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px var(--gym-shadow-dark);
        }
        
        /* Enhanced Typography */
        .gym-heading {
            color: var(--gym-text-primary);
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        
        .gym-subheading {
            color: var(--gym-text-secondary);
            font-weight: 500;
            line-height: 1.6;
        }
        
        /* Enhanced Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        /* Animation delays */
        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }
        .animate-delay-500 { animation-delay: 0.5s; }
        .animate-delay-600 { animation-delay: 0.6s; }
        .animate-delay-700 { animation-delay: 0.7s; }
        .animate-delay-800 { animation-delay: 0.8s; }

        /* Initially hidden for animations */
        .animate-on-load {
            opacity: 0;
        }
        
        /* Admin specific styles */
        .admin-container {
            display: flex;
            min-height: 100vh;
            height: 100%;
        }

        .admin-sidebar {
            width: 280px;
            background-color: var(--gym-dark);
            border-right: 1px solid var(--gym-gray);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 40;
            overflow-y: auto;
        }

        .admin-main {
            flex: 1;
            margin-left: 280px;
            background-color: var(--gym-black);
            overflow-x: hidden;
            overflow-y: auto;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background-color: var(--gym-dark);
            border-bottom: 1px solid var(--gym-gray);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-content {
            padding: 2rem;
            flex-grow: 1;
        }

        .admin-logo {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gym-gray);
            text-align: center;
        }

        .admin-logo img {
            height: 40px;
            width: auto;
        }

        .sidebar-logo-link {
            text-decoration: none;
            border: none;
            outline: none;
            display: inline-block;
        }

        .sidebar-logo-link:hover {
            transform: scale(1.05);
        }

        .admin-nav {
            padding: 1rem 0;
        }

        .admin-nav-item {
            display: block;
            padding: 0.75rem 1.5rem;
            color: var(--gym-text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .admin-nav-item:hover {
            background-color: var(--gym-gray);
            color: var(--gym-text-primary);
            border-left-color: var(--gym-orange);
        }

        .admin-nav-item.active {
            background-color: var(--gym-gray);
            color: var(--gym-orange);
            border-left-color: var(--gym-orange);
            font-weight: 600;
        }

        .admin-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .admin-kpi-card {
            background: linear-gradient(135deg, var(--gym-orange) 0%, var(--gym-orange-dark) 100%);
            border-radius: 16px;
            padding: 1.5rem;
            color: white;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(255, 107, 53, 0.3);
        }

        .admin-kpi-content {
            flex: 1;
        }

        .admin-kpi-title {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .admin-kpi-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .admin-kpi-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .admin-panel {
            background-color: var(--gym-dark);
            border: 1px solid var(--gym-gray);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .admin-panel-header {
            background-color: var(--gym-gray);
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gym-gray);
            font-weight: 600;
            color: var(--gym-text-primary);
        }

        .admin-panel-content {
            padding: 1.5rem;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        /* Responsive table container */
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 768px) {
            .table-container {
                overflow-x: auto;
            }
        }

        @media (min-width: 769px) {
            .table-container {
                overflow-x: visible;
            }
        }

        .admin-table th {
            background-color: var(--gym-gray);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--gym-text-primary);
            border-bottom: 1px solid var(--gym-gray);
        }

        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--gym-gray);
            color: var(--gym-text-secondary);
        }

        .admin-table tr:hover {
            background-color: var(--gym-gray);
        }

        .admin-table tr:hover td {
            color: var(--gym-text-primary);
        }

        .admin-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .admin-badge-success {
            background-color: rgba(34, 197, 94, 0.2);
            color: #4ade80;
        }

        .admin-badge-warning {
            background-color: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
        }

        .admin-badge-danger {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .admin-actions {
            display: flex;
            gap: 0.5rem;
        }

        .admin-search {
            background-color: var(--gym-dark);
            border: 1px solid var(--gym-gray);
            color: var(--gym-text-primary);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            width: 300px;
        }

        .admin-search:focus {
            outline: none;
            border-color: var(--gym-orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        .admin-input {
            background-color: var(--gym-dark);
            border: 1px solid var(--gym-gray);
            color: var(--gym-text-primary);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .admin-input:focus {
            outline: none;
            border-color: var(--gym-orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        .admin-input-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
            min-width: 200px;
        }

        /* Enhanced date input styling for dark mode */
        input[type="date"].admin-input {
            color-scheme: dark;
        }

        input[type="date"].admin-input::-webkit-calendar-picker-indicator {
            background: transparent;
            color: var(--gym-text-primary);
            cursor: pointer;
            filter: invert(1);
        }

        input[type="date"].admin-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            display: none;
        }

        input[type="date"].admin-input::-webkit-clear-button {
            -webkit-appearance: none;
            display: none;
        }

        input[type="date"].admin-input::placeholder {
            color: var(--gym-text-secondary);
            opacity: 0.7;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 240px;
            }
            
            .admin-main {
                margin-left: 240px;
            }
            
            .admin-kpi-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-sidebar.open {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
                min-height: 100vh;
            }
            
            .admin-content {
                padding: 1rem;
                flex-grow: 1;
            }
            
            .admin-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Mobile menu toggle */
        .mobile-menu-toggle {
            display: none;
            background-color: var(--gym-orange);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body class="animate-on-load">
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar" x-data="{ open: false }" :class="{ 'open': open }">
            <!-- Logo -->
            <div class="admin-logo">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-logo-link inline-block hover:opacity-80 transition-opacity duration-200">
                    <img src="{{ asset('img/logo.png') }}" alt="Gym">
                </a>
            </div>

            <!-- Navigation -->
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.members.index') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Membres
                </a>
                <a href="{{ route('admin.abonnements.index') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.abonnements.*') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Abonnements
                </a>
                <a href="{{ route('admin.payments.index') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Paiements
                </a>
                <a href="{{ route('admin.messages.index') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Messages
                </a>
                <a href="{{ route('admin.subscription-requests.index') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.subscription-requests.*') ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Requests
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Bar -->
            <header class="admin-topbar">
                <div class="flex items-center">
                    <button class="mobile-menu-toggle" @click="open = !open">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold ml-4">@yield('header', 'Admin Dashboard')</h1>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Admin Panel Info -->
                    <div class="hidden sm:flex items-center space-x-3">
                        <!-- Admin Panel Title -->
                        <div class="flex items-center bg-gym-gray/50 px-3 py-2 rounded-lg border border-gray-700">
                            <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span class="text-sm font-medium text-white">Admin Panel</span>
                        </div>
                        
                        <!-- Date/Time Badge -->
                        <div class="flex items-center bg-gym-gray/50 px-3 py-2 rounded-lg border border-gray-700">
                            <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm text-gray-300">{{ now()->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="gym-btn-secondary gym-btn-sm">
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 gym-dark-bg rounded-lg shadow-lg py-1 z-10 border border-gray-700">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-white hover:bg-gym-orange transition duration-300">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-white hover:bg-gym-orange transition duration-300">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="admin-content">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-900 border border-green-600 text-green-300 px-4 py-3 rounded-lg mb-4 animate-fade-in">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-900 border border-red-600 text-red-300 px-4 py-3 rounded-lg mb-4 animate-fade-in">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- JavaScript -->
    <script>
        // Initial page load animations
        document.addEventListener('DOMContentLoaded', () => {
            const onLoadElements = document.querySelectorAll('.animate-on-load');
            onLoadElements.forEach((el, index) => {
                setTimeout(() => {
                    el.classList.remove('animate-on-load');
                    el.classList.add('animate-fade-in-up');
                }, index * 100);
            });
        });
        
        // Button click animations
        document.querySelectorAll('.gym-btn-primary, .gym-btn-secondary').forEach(button => {
            button.addEventListener('click', function(e) {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            const sidebar = document.querySelector('.admin-sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>
