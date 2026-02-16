@extends('layouts.public')

@section('title', 'Contact Us - Gym')

@section('content')
<!-- Enhanced Hero Section -->
<section class="relative py-20 gym-black-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 animate-fade-in-up animate-delay-100">{{ __('messages.get_in_touch') }}</h1>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto animate-fade-in-up animate-delay-200">
            {{ __('messages.contact_description') }}
        </p>
    </div>
</section>

<!-- Enhanced Contact Content -->
<section class="py-20 gym-light-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="max-w-2xl mx-auto bg-green-500/20 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg mb-6 animate-fade-in">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Enhanced Contact Information -->
            <div class="lg:col-span-1">
                <div class="gym-card p-8 scroll-animate animate-delay-100">
                    <h2 class="text-2xl font-bold gym-heading mb-6">{{ __('messages.contact_information') }}</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4 group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 gym-orange/20 rounded-lg flex items-center justify-center group-hover:bg-gym-orange/30 transition duration-300">
                                    <svg class="w-5 h-5 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold gym-heading mb-1 group-hover:text-gym-orange transition duration-300">{{ __('messages.address') }}</h3>
                                <p class="gym-subheading">{{ __('messages.guelmim_morocco') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 gym-orange/20 rounded-lg flex items-center justify-center group-hover:bg-gym-orange/30 transition duration-300">
                                    <svg class="w-5 h-5 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold gym-heading mb-1 group-hover:text-gym-orange transition duration-300">{{ __('messages.phone') }}</h3>
                                <p class="gym-subheading">{{ __('messages.phone') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 gym-orange/20 rounded-lg flex items-center justify-center group-hover:bg-gym-orange/30 transition duration-300">
                                    <svg class="w-5 h-5 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold gym-heading mb-1 group-hover:text-gym-orange transition duration-300">{{ __('messages.email') }}</h3>
                                <p class="gym-subheading">{{ __('messages.email') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 gym-orange/20 rounded-lg flex items-center justify-center group-hover:bg-gym-orange/30 transition duration-300">
                                    <svg class="w-5 h-5 gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold gym-heading mb-1 group-hover:text-gym-orange transition duration-300">{{ __('messages.hours') }}</h3>
                                <p class="gym-subheading">
                                    {{ __('messages.opening_hours') }}<br>
                                    {{ __('messages.sunday_closed') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Map Placeholder -->
                <div class="gym-card p-8 mt-8 scroll-animate animate-delay-200">
                    <h3 class="text-xl font-semibold gym-heading mb-4">{{ __('messages.find_us') }}</h3>
                    <div class="gym-img-wrapper gym-img-rounded overflow-hidden h-64">
                        <img src="{{ asset('img/about-us.jpg') }}" alt="Gym Location" class="gym-img-cover">
                    </div>
                </div>
            </div>

            <!-- Enhanced Contact Form -->
            <div class="lg:col-span-2">
                <div class="gym-card p-8 scroll-animate animate-delay-300">
                    <h2 class="text-2xl font-bold gym-heading mb-6">{{ __('messages.send_us_a_message') }}</h2>
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label for="name" class="gym-label">{{ __('messages.name') }} *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       class="gym-input w-full">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 animate-fade-in">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="gym-label">{{ __('auth.email') }} *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                       class="gym-input w-full">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600 animate-fade-in">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subject" class="gym-label">{{ __('messages.subject') }}</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                   class="gym-input w-full">
                            @error('subject')
                                <p class="mt-2 text-sm text-red-600 animate-fade-in">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message" class="gym-label">{{ __('messages.message') }} *</label>
                            <textarea id="message" name="message" rows="6" required
                                      class="gym-input w-full resize-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-2 text-sm text-red-600 animate-fade-in">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <button type="submit" class="gym-btn-primary w-full group">
                                {{ __('messages.send_message') }}
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced FAQ Section -->
<section class="py-20 gym-white-bg scroll-animate">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4 animate-fade-in-up animate-delay-100">{{ __('messages.frequently_asked_questions') }}</h2>
            <p class="text-lg gym-subheading animate-fade-in-up animate-delay-200">{{ __('messages.faq_description') }}</p>
        </div>

        <div class="space-y-4">
            <div class="gym-card p-6 scroll-animate animate-delay-100 group">
                <h3 class="text-lg font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.faq1_question') }}</h3>
                <p class="gym-subheading">{{ __('messages.faq1_answer') }}</p>
            </div>
            
            <div class="gym-card p-6 scroll-animate animate-delay-200 group">
                <h3 class="text-lg font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.faq2_question') }}</h3>
                <p class="gym-subheading">{{ __('messages.faq2_answer') }}</p>
            </div>
            
            <div class="gym-card p-6 scroll-animate animate-delay-300 group">
                <h3 class="text-lg font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.faq3_question') }}</h3>
                <p class="gym-subheading">{{ __('messages.faq3_answer') }}</p>
            </div>
            
            <div class="gym-card p-6 scroll-animate animate-delay-400 group">
                <h3 class="text-lg font-semibold gym-heading mb-2 group-hover:text-gym-orange transition duration-300">{{ __('messages.faq4_question') }}</h3>
                <p class="gym-subheading">{{ __('messages.faq4_answer') }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
