<!-- Footer -->
<footer class="relative overflow-hidden" style="background-image: url('{{ asset('img/footer-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <!-- Dark overlay for readability -->
    <div class="absolute inset-0 bg-black/80"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Left Section: Logo + Slogan -->
            <div>
                <a href="{{ route('home') }}" class="flex items-center group mb-4">
                    <div class="h-10 w-auto overflow-hidden">
                        <img src="{{ asset('img/logo.png') }}" alt="Gym" class="h-full w-auto object-contain transition-transform duration-300 group-hover:scale-110" style="height: 40px; width: auto;">
                    </div>
                </a>
                <p class="text-gray-400 text-sm">{{ __('messages.your_fitness_our_mission') }}</p>
            </div>
            
            <!-- Middle Section: Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">{{ __('messages.quick_links') }}</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-gym-orange transition-colors duration-200">
                            {{ __('messages.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="text-gray-400 hover:text-gym-orange transition-colors duration-200">
                            {{ __('messages.services') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('abonnements') }}" class="text-gray-400 hover:text-gym-orange transition-colors duration-200">
                            {{ __('messages.subscriptions') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-gray-400 hover:text-gym-orange transition-colors duration-200">
                            {{ __('messages.contact_us') }}
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Right Section: Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">{{ __('messages.contact_info') }}</h4>
                <div class="space-y-3">
                    <!-- Address -->
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gym-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-gray-400 text-sm">{{ __('messages.guelmim_morocco') }}</span>
                    </div>
                    
                    <!-- Opening Hours -->
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gym-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-gray-400 text-sm">{{ __('messages.opening_hours') }}</span>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gym-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-gray-400 text-sm">{{ __('messages.email') }}</span>
                    </div>
                    
                    <!-- Phone -->
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gym-orange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="text-gray-400 text-sm">{{ __('messages.phone') }}</span>
                    </div>
                    
                </div>
                
                <!-- Social Links -->
                <div class="mt-4 flex space-x-4">
                    <a href="#" class="text-gray-500 hover:text-gym-orange transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-gym-orange transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-gym-orange transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Bottom Copyright Line -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} Gym. {{ __('messages.all_rights_reserved') }}
            </p>
        </div>
    </div>
</footer>
