@extends('layouts.public')

@section('title', 'Services - Gym')

@section('content')
<!-- Services Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('img/hero/hero-2.jpg') }}" 
             alt="Services Hero Background" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
            {{ __('messages.our_services') }}
        </h1>
        <p class="text-xl md:text-2xl lg:text-3xl mb-8 max-w-3xl mx-auto leading-relaxed font-light">
            {{ __('messages.transform_body_mind') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="#services-grid" class="gym-btn-primary text-lg px-8 py-4">
                {{ __('messages.explore_services') }}
            </a>
            <a href="/abonnements" class="gym-btn-secondary text-lg px-8 py-4">
                {{ __('messages.view_memberships') }}
            </a>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- Services Grid Section -->
<section id="services-grid" class="py-20 gym-light-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4">{{ __('messages.premium_fitness_services') }}</h2>
            <p class="text-lg gym-subheading max-w-3xl mx-auto">
                {{ __('messages.services_description') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/services/services-1.jpg') }}" 
                         alt="Personal Training" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.personal_training') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.one_on_one_coaching') }} personalized to your fitness goals and schedule
                    </p>
                    <div class="mt-4">
                        <!-- Non-clickable service card -->
                    </div>
                </div>
            </div>

            <!-- Service Card 2 -->
            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/services/services-2.jpg') }}" 
                         alt="Group Classes" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.group_classes') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.energizing_group_workouts') }} including yoga, HIIT, cycling, and strength training classes
                    </p>
                    <div class="flex items-center gym-orange font-semibold group-hover:gym-orange-text-hover transition duration-300">
                        <a href="{{ route('services.schedule') }}" class="flex items-center">
                            <span>{{ __('messages.view_schedule') }}</span>
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-2 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service Card 3 -->
            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/services/services-3.jpg') }}" 
                         alt="Strength Training" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.strength_training') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.build_muscle_increase_power') }}
                    </p>
                    <div class="mt-4">
                        <!-- Non-clickable service card -->
                    </div>
                </div>
            </div>

            <!-- Service Card 4 -->
            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/services/services-4.jpg') }}" 
                         alt="Cardio Fitness" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.cardio_fitness') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.improve_endurance_heart_health') }}
                    </p>
                    <div class="mt-4">
                        <!-- Non-clickable service card -->
                    </div>
                </div>
            </div>

            <!-- Additional Service Cards -->
            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/gallery/gallery-2.jpg') }}" 
                         alt="Nutrition Coaching" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.nutrition_coaching') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.expert_nutrition_guidance') }}
                    </p>
                    <div class="mt-4">
                        <!-- Non-clickable service card -->
                    </div>
                </div>
            </div>

            <div class="gym-card group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('img/gallery/gallery-3.jpg') }}" 
                         alt="Wellness Programs" 
                         class="gym-img-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold gym-heading mb-3">{{ __('messages.wellness_programs') }}</h3>
                    <p class="gym-subheading mb-4">
                        {{ __('messages.holistic_wellness_services') }}
                    </p>
                    <div class="mt-4">
                        <!-- Non-clickable service card -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gym-orange-bg">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold text-white mb-6">{{ __('messages.ready_to_transform_your_life') }}</h2>
        <p class="text-xl text-white/90 mb-8">
            {{ __('messages.cta_description_alt') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="/abonnements" class="gym-btn-primary">
                {{ __('messages.start_your_journey') }}
            </a>
            <a href="/contact" class="gym-btn-secondary">
                {{ __('messages.get_free_consultation') }}
            </a>
        </div>
    </div>
</section>
@endsection
