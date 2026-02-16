<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gym')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Enhanced CSS with Animations (Dark Mode Removed) -->
    <style>
        :root {
            /* Logo-based Primary Color */
            --primary: #FF6B35;
            --primary-hover: #E55A2B;
            --bg-dark: #0b0b0b;
            --bg-dark-2: #121212;
            --text: #ffffff;
            --text-muted: #bfbfbf;
            --border: rgba(255,255,255,0.08);
            
            /* Legacy variables for compatibility */
            --gym-orange: var(--primary);
            --gym-orange-dark: var(--primary-hover);
            --gym-orange-light: #FF8C5A;
            --gym-black: var(--bg-dark);
            --gym-dark: var(--bg-dark-2);
            --gym-gray: #2A2A2A;
            --gym-light: #F8F8F8;
            --gym-white: #FFFFFF;
            --gym-border: var(--border);
            --gym-text-primary: var(--text);
            --gym-text-secondary: var(--text-muted);
            --gym-shadow: rgba(0, 0, 0, 0.3);
            --gym-shadow-dark: rgba(0, 0, 0, 0.5);
            
            /* Global Theme Variables */
            --bg: var(--bg-dark);
            --bg2: var(--bg-dark-2);
            --accent: var(--primary);
        }

        /* Base Styles */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        
        /* Ensure all interactive elements work */
        a, button, input, select, textarea, .btn, [onclick], [role="button"] {
            pointer-events: auto !important;
            position: relative !important;
            z-index: 10000 !important;
            -webkit-tap-highlight-color: transparent !important;
            -webkit-touch-callout: none !important;
            -webkit-user-select: text !important;
            -moz-user-select: text !important;
            -ms-user-select: text !important;
            user-select: text !important;
        }
        
        /* Prevent any overlays from blocking interactions */
        *::before, *::after {
            pointer-events: none !important;
            z-index: -1 !important;
        }
        
        /* Ensure all content is selectable */
        p, span, div, h1, h2, h3, h4, h5, h6 {
            -webkit-user-select: text !important;
            -moz-user-select: text !important;
            -ms-user-select: text !important;
            user-select: text !important;
            pointer-events: auto !important;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Ensure images load properly */
        img {
            display: block;
            max-width: 100%;
            height: auto;
        }
        
        /* Hero section specific styles */
        .hero-bg {
            background-image: url('{{ asset("img/hero/hero-1.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 90vh;
        }
        
        /* Enhanced Gym theme colors */
        .gym-orange { color: var(--gym-orange); }
        .gym-orange-bg { background-color: var(--gym-orange); }
        .gym-orange-dark-bg { background-color: var(--gym-orange-dark); }
        .gym-orange-light-bg { background-color: var(--gym-orange-light); }
        /* Background Classes - Dark Theme Only */
        .gym-black-bg { background-color: var(--gym-black); }
        .gym-dark-bg { background-color: var(--gym-dark); }
        .gym-gray-bg { background-color: var(--gym-gray); }
        .gym-light-bg { background-color: var(--gym-dark); } /* Changed from light to dark */
        .gym-white-bg { background-color: var(--gym-dark); } /* Changed from white to dark */
        
        .gym-orange-hover:hover { background-color: var(--gym-orange-dark); }
        .gym-orange-text-hover:hover { color: var(--gym-orange-dark); }
        
        /* Enhanced Button styles - UNIVERSAL */
        .btn-primary,
        .gym-btn-primary,
        .btn-primary,
        button[type="submit"],
        input[type="submit"],
        .cta-btn.primary,
        a.btn.primary {
            background: var(--primary) !important;
            color: var(--text) !important;
            border: none !important;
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
            text-decoration: none !important;
            cursor: pointer;
            font-size: 16px;
            line-height: 1.5;
        }

        .btn-primary::before,
        .gym-btn-primary::before,
        .btn-primary::before,
        button[type="submit"]::before,
        input[type="submit"]::before,
        .cta-btn.primary::before,
        a.btn.primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before,
        .gym-btn-primary:hover::before,
        .btn-primary:hover::before,
        button[type="submit"]:hover::before,
        input[type="submit"]:hover::before,
        .cta-btn.primary:hover::before,
        a.btn.primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover,
        .gym-btn-primary:hover,
        .btn-primary:hover,
        button[type="submit"]:hover,
        input[type="submit"]:hover,
        .cta-btn.primary:hover,
        a.btn.primary:hover {
            background: var(--primary-hover) !important;
            color: var(--text) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--gym-shadow-dark);
        }

        .btn-primary:active,
        .gym-btn-primary:active,
        .btn-primary:active,
        button[type="submit"]:active,
        input[type="submit"]:active,
        .cta-btn.primary:active,
        a.btn.primary:active {
            transform: translateY(0);
            box-shadow: 0 4px 14px var(--gym-shadow);
        }
        
        .btn-outline,
        .gym-btn-secondary,
        .btn-secondary,
        .cta-btn.secondary,
        a.btn.secondary {
            background: transparent !important;
            color: var(--primary) !important;
            border: 2px solid var(--primary) !important;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px var(--gym-shadow);
            text-decoration: none !important;
            cursor: pointer;
            font-size: 16px;
            line-height: 1.5;
        }
        
        .btn-outline:hover,
        .gym-btn-secondary:hover,
        .btn-secondary:hover,
        .cta-btn.secondary:hover,
        a.btn.secondary:hover {
            background: var(--primary) !important;
            color: var(--text) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--gym-shadow-dark);
        }

        .btn-outline:active,
        .gym-btn-secondary:active,
        .btn-secondary:active,
        .cta-btn.secondary:active,
        a.btn.secondary:active {
            transform: translateY(0);
        }

        /* Force all buttons to be visible and clickable */
        button, .btn, a.btn, input[type="submit"], input[type="button"] {
            color: inherit !important;
            pointer-events: auto !important;
            position: relative !important;
            z-index: 100 !important;
        }
        
        /* Ensure links are clickable */
        a {
            pointer-events: auto !important;
            position: relative !important;
            z-index: 100 !important;
        }
        
        /* Fix any pseudo-element blocking clicks */
        .gym-btn-primary::before,
        .gym-btn-secondary::before,
        .btn-primary::before,
        .btn-outline::before,
        button[type="submit"]::before,
        input[type="submit"]::before {
            pointer-events: none !important;
            z-index: -1 !important;
        }

        /* Override any conflicting styles */
        .bg-white { background-color: var(--bg-dark-2) !important; }
        .bg-gray-50 { background-color: var(--bg-dark-2) !important; }
        .bg-gray-100 { background-color: var(--bg-dark-2) !important; }
        .bg-gray-200 { background-color: var(--gym-gray) !important; }
        .text-gray-900 { color: var(--text) !important; }
        .text-gray-600 { color: var(--text-muted) !important; }
        .text-gray-700 { color: var(--text-muted) !important; }
        .text-gray-800 { color: var(--text) !important; }
        
        /* Force dark theme on all common white backgrounds */
        section, .section, .container, main {
            background-color: var(--bg-dark-2) !important;
            pointer-events: auto !important;
            position: relative !important;
            z-index: 1 !important;
        }
        
        /* Ensure all text is visible */
        h1, h2, h3, h4, h5, h6 {
            color: var(--text) !important;
        }
        
        p, span, div {
            color: var(--text-muted) !important;
        }
        
        /* Override any inline styles that might cause issues */
        [style*="background: white"], [style*="background:white"], [style*="background-color: white"], [style*="background-color:white"] {
            background-color: var(--bg-dark-2) !important;
        }
        
        [style*="color: white"], [style*="color:white"] {
            color: var(--text) !important;
        }
        
        /* Enhanced Card styles */
        .gym-card {
            background-color: var(--bg-dark-2);
            border-radius: 16px;
            box-shadow: 0 4px 20px var(--gym-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: 1px solid var(--border);
            pointer-events: auto !important;
        }
        
        .gym-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px var(--gym-shadow-dark);
        }
        
        .gym-card-dark {
            background-color: var(--gym-dark);
            color: white;
            border-color: var(--gym-gray);
        }
        
        /* Enhanced Image styles */
        .gym-img-rounded {
            border-radius: 16px;
            overflow: hidden;
        }
        
        .gym-img-cover {
            object-fit: cover;
            width: 100%;
            height: 100%;
            transition: transform 0.3s ease;
        }

        .gym-img-wrapper:hover .gym-img-cover {
            transform: scale(1.05);
        }
        
        .gym-img-overlay {
            position: relative;
            overflow: hidden;
        }

        .gym-img-overlay::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gym-img-overlay:hover::after {
            opacity: 1;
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
        
        /* Navbar active link styles */
        .nav-link-active {
            color: var(--gym-orange) !important;
            position: relative;
        }

        .nav-link-active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            height: 2px;
            background-color: var(--gym-orange);
            border-radius: 2px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Navbar link hover underline effect */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 100%;
            height: 2px;
            background-color: var(--gym-orange);
            border-radius: 2px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        /* Navbar styles */
        .navbar-sticky {
            backdrop-filter: blur(12px);
            background-color: rgba(15, 15, 15, 0.95);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Form styles */
        .gym-input {
            background-color: var(--gym-dark);
            border: 2px solid var(--gym-gray);
            color: var(--gym-text-primary);
            border-radius: 12px;
            padding: 14px 20px;
            transition: all 0.3s ease;
        }

        .gym-input:focus {
            outline: none;
            border-color: var(--gym-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1);
            transform: translateY(-1px);
        }

        .gym-label {
            color: var(--gym-text-primary);
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            transition: color 0.3s ease;
        }


        /* Hero gradient overlay */
        .hero-gradient-overlay {
            background: linear-gradient(135deg, 
                rgba(255, 107, 53, 0.9) 0%, 
                rgba(229, 90, 43, 0.8) 50%, 
                rgba(0, 0, 0, 0.7) 100%
            );
        }

        /* Table styles */
        .gym-table {
            background-color: var(--gym-dark);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px var(--gym-shadow);
        }

        .gym-table-row:hover {
            background-color: var(--gym-gray);
        }

        .gym-table-row:nth-child(even) {
            background-color: var(--gym-gray);
        }

        .gym-table-row:nth-child(even):hover {
            background-color: var(--gym-gray);
        }

        /* Scroll animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Fix for object-cover in older browsers */
        .object-cover {
            object-fit: cover;
            font-family: 'object-fit: cover;';
        }

        /* Loading states */
        .skeleton {
            background: linear-gradient(90deg, var(--gym-gray) 25%, var(--gym-border) 50%, var(--gym-gray) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body class="animate-on-load">
    <!-- Enhanced Navbar -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Left: Logo Only -->
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center group">
                        <div class="h-10 w-auto overflow-hidden">
                            <img src="{{ asset('img/logo.png') }}" alt="Gym" class="h-full w-auto object-contain transition-transform duration-300 group-hover:scale-110">
                        </div>
                    </a>
                </div>
                
                <!-- Center: Navigation Links -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="/" 
                           class="nav-link text-white hover:text-gym-orange px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:bg-white/10 {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                            Home
                        </a>
                        <a href="/services" 
                           class="nav-link text-white hover:text-gym-orange px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:bg-white/10 {{ request()->routeIs('services') ? 'nav-link-active' : '' }}">
                            Services
                        </a>
                        <a href="/abonnements" 
                           class="nav-link text-white hover:text-gym-orange px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:bg-white/10 {{ request()->routeIs('abonnements') ? 'nav-link-active' : '' }}">
                            Abonnements
                        </a>
                        <a href="/contact" 
                           class="nav-link text-white hover:text-gym-orange px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:bg-white/10 {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">
                            Contact Us
                        </a>
                    </div>
                </div>
                
                <!-- Right: Auth Links Only -->
                <div class="hidden md:flex items-center space-x-4">
                    
                    @guest
                        <a href="{{ route('login') }}" class="gym-btn-secondary text-sm">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="gym-btn-primary text-sm">
                            Register
                        </a>
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="gym-btn-primary text-sm">
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 gym-black-bg rounded-lg shadow-lg py-1 z-10 border border-gray-700">
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-white hover:bg-gym-orange transition duration-300">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-white hover:bg-gym-orange transition duration-300">Logout</button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
        
        <!-- Mobile menu button -->
        <div class="md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" 
                   class="nav-link text-white hover:text-gym-orange block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                    Home
                </a>
                <a href="/services" 
                   class="nav-link text-white hover:text-gym-orange block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('services') ? 'nav-link-active' : '' }}">
                    Services
                </a>
                <a href="/abonnements" 
                   class="nav-link text-white hover:text-gym-orange block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('abonnements') ? 'nav-link-active' : '' }}">
                    Abonnements
                </a>
                <a href="/contact" 
                   class="nav-link text-white hover:text-gym-orange block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">
                    Contact Us
                </a>
                @guest
                    <a href="{{ route('login') }}" class="gym-btn-secondary text-sm block mt-2">Login</a>
                    <a href="{{ route('register') }}" class="gym-btn-primary text-sm block mt-2">Register</a>
                @else
                    <a href="{{ route('profile') }}" class="gym-btn-primary text-sm block mt-2">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="gym-btn-secondary text-sm block w-full mt-2">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-green-900 border border-green-600 text-green-300 px-4 py-3 rounded-lg animate-fade-in">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-red-900 border border-red-600 text-red-300 px-4 py-3 rounded-lg animate-fade-in">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('layouts.footer')

    <!-- Enhanced JavaScript (Dark Mode Removed) -->
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                navbar.classList.add('navbar-sticky');
            } else {
                navbar.classList.remove('navbar-sticky');
            }
            
            lastScrollY = currentScrollY;
        });
        
        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        
        // Observe all scroll-animate elements
        document.addEventListener('DOMContentLoaded', () => {
            const animateElements = document.querySelectorAll('.scroll-animate');
            animateElements.forEach(el => observer.observe(el));
            
            // Initial page load animations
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
    </script>
</body>
</html>
