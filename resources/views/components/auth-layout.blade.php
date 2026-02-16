<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gym Naim')</title>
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
            width: 100%;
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
        
        .gym-card-dark {
            background-color: var(--gym-dark);
            color: white;
            border-color: var(--gym-gray);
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
        
        /* Form styles */
        .gym-input {
            background-color: var(--gym-dark);
            border: 2px solid var(--gym-gray);
            color: var(--gym-text-primary);
            border-radius: 12px;
            padding: 14px 20px;
            transition: all 0.3s ease;
            width: 100%;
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

        /* Auth specific styles */
        .auth-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--gym-black) 0%, var(--gym-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(255, 107, 53, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(255, 107, 53, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .auth-card {
            background-color: var(--gym-dark);
            border: 1px solid var(--gym-gray);
            border-radius: 20px;
            box-shadow: 0 20px 40px var(--gym-shadow-dark);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-logo img {
            height: 60px;
            width: auto;
            margin: 0 auto;
        }

        .auth-title {
            text-align: center;
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--gym-text-primary);
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            text-align: center;
            color: var(--gym-text-secondary);
            margin-bottom: 2rem;
        }

        .auth-link {
            color: var(--gym-orange);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .auth-link:hover {
            color: var(--gym-orange-dark);
            text-decoration: underline;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: auto;
            margin-right: 0.75rem;
            accent-color: var(--gym-orange);
        }

        .checkbox-wrapper label {
            color: var(--gym-text-secondary);
            font-size: 0.875rem;
        }

        .auth-divider {
            text-align: center;
            margin: 1.5rem 0;
            position: relative;
        }

        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: var(--gym-gray);
        }

        .auth-divider span {
            background-color: var(--gym-dark);
            padding: 0 1rem;
            color: var(--gym-text-secondary);
            font-size: 0.875rem;
        }

        .error-message {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .success-message {
            background-color: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .input-error {
            color: #f87171;
            font-size: 0.875rem;
            margin-top: 0.5rem;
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

        /* Responsive */
        @media (max-width: 640px) {
            .auth-container {
                padding: 1rem;
            }
            
            .auth-card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body class="animate-on-load">
    <div class="auth-container">
        <div class="auth-card animate-fade-in-up">
            <!-- Logo -->
            <div class="auth-logo">
                <a href="/">
                    <img src="{{ asset('img/logo.png') }}" alt="Gym Naim">
                </a>
            </div>

            <!-- Flash Messages -->
            @if(session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Content -->
            {{ $slot }}
        </div>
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
    </script>
</body>
</html>
