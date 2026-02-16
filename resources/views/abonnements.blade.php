@extends('layouts.public')

@section('title', 'Abonnements - Gym Naim')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 gym-orange-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Membership Plans</h1>
        <p class="text-xl text-white/90 max-w-3xl mx-auto">
            Choose the perfect membership for your fitness goals and start your transformation journey today
        </p>
    </div>
</section>

<!-- Membership Plans -->
<section class="py-20 gym-light-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($abonnements as $index => $abonnement)
                    <div class="gym-card transform hover:scale-105 transition-all duration-300">
                        <!-- Card Image -->
                        <div class="relative h-48">
                            <img src="{{ asset('img/services/services-' . (($index % 4) + 1) . '.jpg') }}" 
                                 alt="{{ $abonnement->name }}" 
                                 class="gym-img-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-500/20 text-green-400 border border-green-500/30">
                                    Active
                                </span>
                            </div>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6">
                            <div class="text-center mb-6">
                                <h3 class="text-2xl font-bold gym-heading mb-2">{{ $abonnement->name }}</h3>
                                @if($abonnement->description)
                                    <p class="gym-subheading mb-4">{{ $abonnement->description }}</p>
                                @endif
                                <div class="text-4xl font-bold gym-orange mb-2">
                                    @moneyMad($abonnement->price)
                                </div>
                                <div class="text-sm gym-subheading">
                                    {{ $abonnement->duration_days }} days
                                </div>
                            </div>
                            
                            <!-- Features List -->
                            <div class="mb-6 space-y-2">
                                <div class="flex items-center text-sm gym-subheading">
                                    <svg class="w-4 h-4 gym-orange mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Full gym access
                                </div>
                                <div class="flex items-center text-sm gym-subheading">
                                    <svg class="w-4 h-4 gym-orange mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Free fitness assessment
                                </div>
                                <div class="flex items-center text-sm gym-subheading">
                                    <svg class="w-4 h-4 gym-orange mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Nutrition guidance
                                </div>
                            </div>
                            
                            <!-- Action Button -->
                            @auth
                                @if(auth()->user()->role === 'user')
                                    <form action="{{ route('user.abonnements.choose', $abonnement) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full gym-btn-primary">
                                            Choose This Plan
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full gym-btn-primary text-center">
                                    Login to Choose
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
                            <div class="max-w-2xl mx-auto">
                                <svg class="w-16 h-16 text-yellow-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="text-xl font-semibold text-yellow-800 mb-2">No Membership Plans Available</h3>
                                <p class="text-yellow-700 mb-4">
                                    Please check back later or contact us for more information about our membership options.
                                </p>
                                <a href="/contact" class="gym-btn-primary">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Additional Benefits Section -->
<section class="py-20 gym-dark-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4">Why Choose Gym?</h2>
            <p class="text-lg gym-subheading">Experience the difference with our premium amenities and expert support</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 gym-orange/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold gym-heading mb-2">State-of-the-Art Equipment</h3>
                            <p class="gym-subheading">Latest fitness technology and premium equipment for effective workouts</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 gym-orange/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold gym-heading mb-2">Expert Trainers</h3>
                            <p class="gym-subheading">Certified professionals dedicated to helping you achieve your fitness goals</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 gym-orange/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold gym-heading mb-2">Supportive Community</h3>
                            <p class="gym-subheading">Join a motivating community of fitness enthusiasts on similar journeys</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <div class="gym-img-rounded overflow-hidden shadow-xl">
                    <img src="{{ asset('img/hero/hero-2.jpg') }}" alt="Gym Facilities" class="gym-img-cover h-96">
                    <div class="absolute inset-0 bg-gradient-to-r from-gym-orange/20 to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gym-orange-bg">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold text-white mb-6">Start Your Fitness Journey Today</h2>
        <p class="text-xl text-white/90 mb-8">
            Join our community and transform your life with expert guidance and state-of-the-art facilities.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="/contact" class="gym-btn-primary">
                Get Free Consultation
            </a>
            <a href="/services" class="gym-btn-secondary">
                Explore Services
            </a>
        </div>
    </div>
</section>
@endsection
