@extends('layouts.public')

@section('title', 'Home - Gym')

@section('content')
<!-- Enhanced Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('img/hero/hero-1.jpg') }}" 
             alt="Home Hero Background" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    
    <!-- Content with Animations -->
    <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight animate-fade-in-up animate-delay-200">
            @if(auth()->check())
                {{ __('messages.welcome_to_gym') }}, <span class="text-gym-orange">{{ auth()->user()->name }}</span>!
            @else
                <span class="bg-gradient-to-r from-white to-gym-orange bg-clip-text text-transparent">{{ __('messages.transform_your_life') }}</span>
            @endif
        </h1>
        <p class="text-lg md:text-xl lg:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed animate-fade-in-up animate-delay-400 opacity-90">
            {{ __('messages.fitness_journey_starts_here') }}
        </p>
        @guest
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up animate-delay-600">
                <a href="{{ route('register') }}" class="gym-btn-primary text-lg px-8 py-4 group">
                    {{ __('messages.get_started_today') }}
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                <a href="/services" class="gym-btn-secondary text-lg px-8 py-4 group">
                    {{ __('messages.our_services') }}
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @endguest
    </div>
    
    <!-- Enhanced Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce animate-delay-800">
        <div class="flex flex-col items-center">
            <span class="text-white/60 text-sm mb-2">{{ __('messages.scroll_down') }}</span>
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </div>
</section>

<!-- Enhanced Services Showcase -->
<section class="py-20 gym-light-bg scroll-animate">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4 animate-fade-in-up animate-delay-100">{{ __('messages.our_services_title') }}</h2>
            <p class="text-lg gym-subheading animate-fade-in-up animate-delay-200">{{ __('messages.professional_training_programs') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Service 1 -->
            <div class="gym-card group cursor-pointer scroll-animate animate-delay-100">
                <div class="gym-img-wrapper relative overflow-hidden h-64">
                    <img src="{{ asset('img/services/services-1.jpg') }}" 
                         alt="Personal Training" 
                         class="gym-img-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.personal_training') }}</h3>
                    <p class="gym-subheading">{{ __('messages.one_on_one_coaching') }}</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="gym-card group cursor-pointer scroll-animate animate-delay-200">
                <div class="gym-img-wrapper relative overflow-hidden h-64">
                    <img src="{{ asset('img/services/services-2.jpg') }}" 
                         alt="Group Classes" 
                         class="gym-img-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.group_classes') }}</h3>
                    <p class="gym-subheading">{{ __('messages.energizing_group_workouts') }}</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="gym-card group cursor-pointer scroll-animate animate-delay-300">
                <div class="gym-img-wrapper relative overflow-hidden h-64">
                    <img src="{{ asset('img/services/services-3.jpg') }}" 
                         alt="Strength Training" 
                         class="gym-img-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.strength_training') }}</h3>
                    <p class="gym-subheading">{{ __('messages.build_muscle_increase_power') }}</p>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="gym-card group cursor-pointer scroll-animate animate-delay-400">
                <div class="gym-img-wrapper relative overflow-hidden h-64">
                    <img src="{{ asset('img/services/services-4.jpg') }}" 
                         alt="Cardio Fitness" 
                         class="gym-img-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.cardio_fitness') }}</h3>
                    <p class="gym-subheading">{{ __('messages.improve_endurance_heart_health') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced About Section with Alternating Layout -->
<section class="py-20 gym-white-bg scroll-animate">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1 animate-slide-in-left">
                <span class="gym-orange font-semibold text-sm uppercase tracking-wide mb-4 inline-block">{{ __('messages.about_gym') }}</span>
                <h2 class="text-4xl font-bold gym-heading mb-6">{{ __('messages.more_than_just_a_gym') }}</h2>
                <p class="text-lg gym-subheading mb-6">
                    {{ __('messages.about_description_1') }}
                </p>
                <p class="text-lg gym-subheading mb-8">
                    {{ __('messages.about_description_2') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/contact" class="gym-btn-primary">
                        {{ __('messages.visit_us_today') }}
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="/abonnements" class="gym-btn-secondary">
                        {{ __('messages.view_plans') }}
                    </a>
                </div>
            </div>
            <div class="order-1 lg:order-2 animate-slide-in-right">
                <div class="gym-img-rounded overflow-hidden shadow-xl relative">
                    <img src="{{ asset('img/about-us.jpg') }}" alt="About Gym" class="gym-img-cover h-96">
                    <div class="absolute inset-0 bg-gradient-to-r from-gym-orange/20 to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Enhanced CTA Section -->
<section class="py-20 gym-orange-bg scroll-animate">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold text-white mb-6 animate-fade-in-up animate-delay-100">{{ __('messages.ready_to_start_your_journey') }}</h2>
        <p class="text-xl text-white/90 mb-8 animate-fade-in-up animate-delay-200">
            {{ __('messages.cta_description') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up animate-delay-300">
            <a href="/abonnements" class="gym-btn-primary text-lg px-8 py-4">
                {{ __('messages.view_memberships') }}
            </a>
            <a href="/contact" class="gym-btn-secondary text-lg px-8 py-4">
                {{ __('messages.contact_us_action') }}
            </a>
        </div>
    </div>
</section>

<!-- Enhanced CSS Animations -->
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes float-delayed {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    
    @keyframes float-delayed-2 {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-25px); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-float-delayed {
        animation: float-delayed 8s ease-in-out infinite;
    }
    
    .animate-float-delayed-2 {
        animation: float-delayed-2 10s ease-in-out infinite;
    }
</style>
@endsection
