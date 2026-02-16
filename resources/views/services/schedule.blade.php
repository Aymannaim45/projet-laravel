@extends('layouts.public')

@section('title', 'Class Schedule - Gym')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('img/classes/class-1.jpg') }}" 
             alt="Schedule Hero Background" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
            Class Schedule
        </h1>
        <p class="text-xl md:text-2xl lg:text-3xl mb-8 max-w-3xl mx-auto leading-relaxed font-light">
            Find the perfect class time that fits your busy schedule
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="#schedule-table" class="gym-btn-primary text-lg px-8 py-4">
                View Schedule
            </a>
            <a href="/abonnements" class="gym-btn-secondary text-lg px-8 py-4">
                Join Now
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

<!-- Schedule Table Section -->
<section id="schedule-table" class="py-20 gym-light-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4">Weekly Class Schedule</h2>
            <p class="text-lg gym-subheading max-w-3xl mx-auto">
                All classes are led by certified instructors and suitable for all fitness levels
            </p>
        </div>

        <!-- Schedule Filters -->
        <div class="flex justify-center mb-8">
            <button class="gym-btn-primary px-6 py-2">All Classes</button>
        </div>

        <!-- Schedule Table -->
        <div class="overflow-x-auto">
            <table class="w-full bg-gym-dark rounded-lg overflow-hidden">
                <thead class="bg-gym-orange">
                    <tr>
                        <th class="px-6 py-4 text-left text-white font-semibold">Time</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Monday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Tuesday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Wednesday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Thursday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Friday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Saturday</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Sunday</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Morning Classes -->
                    <tr class="border-t border-gym-gray">
                        <td class="px-6 py-4 gym-subheading font-semibold">06:00 - 07:00</td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Yoga Flow</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">HIIT Cardio</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Yoga Flow</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">HIIT Cardio</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Strength Training</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Yoga Flow</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4 text-center gym-subheading">Closed</td>
                    </tr>

                    <!-- Mid-Morning Classes -->
                    <tr class="border-t border-gym-gray">
                        <td class="px-6 py-4 gym-subheading font-semibold">07:30 - 08:30</td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Strength Training</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Circuit Training</div>
                            <div class="text-sm gym-subheading">Emma W.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Strength Training</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Circuit Training</div>
                            <div class="text-sm gym-subheading">Emma W.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Boxing Fitness</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Pilates</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4 text-center gym-subheading">Closed</td>
                    </tr>

                    <!-- Evening Classes -->
                    <tr class="border-t border-gym-gray">
                        <td class="px-6 py-4 gym-subheading font-semibold">17:00 - 18:00</td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Spin Class</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Yoga Flow</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Spin Class</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Boxing Fitness</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Zumba Dance</div>
                            <div class="text-sm gym-subheading">Emma W.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Spin Class</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4 text-center gym-subheading">Closed</td>
                    </tr>

                    <!-- Late Evening Classes -->
                    <tr class="border-t border-gym-gray">
                        <td class="px-6 py-4 gym-subheading font-semibold">18:30 - 19:30</td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Boxing Fitness</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Strength Training</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Boxing Fitness</div>
                            <div class="text-sm gym-subheading">John S.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Yoga Flow</div>
                            <div class="text-sm gym-subheading">Sarah J.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">HIIT Cardio</div>
                            <div class="text-sm gym-subheading">Emma W.</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="gym-orange font-semibold">Zumba Dance</div>
                            <div class="text-sm gym-subheading">Mike D.</div>
                        </td>
                        <td class="px-6 py-4 text-center gym-subheading">Closed</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Class Types Section -->
<section class="py-20 gym-dark-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold gym-heading mb-4">Class Types</h2>
            <p class="text-lg gym-subheading max-w-3xl mx-auto">
                Learn more about our different class offerings and find what suits you best
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Class Type 1 -->
            <div class="gym-card">
                <div class="p-6">
                    <div class="w-16 h-16 gym-orange-bg rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7m0 0v-7l9 7v-7m-9 7h18"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold gym-heading mb-3">Strength Training</h3>
                    <p class="gym-subheading mb-4">
                        Build muscle and increase strength with resistance training exercises
                    </p>
                    <div class="space-y-2 gym-subheading">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            45-60 minutes
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            All levels
                        </div>
                    </div>
                </div>
            </div>

            <!-- Class Type 2 -->
            <div class="gym-card">
                <div class="p-6">
                    <div class="w-16 h-16 gym-orange-bg rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7m0 0v-7l9 7v-7m-9 7h18"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold gym-heading mb-3">Cardio Classes</h3>
                    <p class="gym-subheading mb-4">
                        Improve endurance and burn calories with heart-pumping workouts
                    </p>
                    <div class="space-y-2 gym-subheading">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            30-45 minutes
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            High intensity
                        </div>
                    </div>
                </div>
            </div>

            <!-- Class Type 3 -->
            <div class="gym-card">
                <div class="p-6">
                    <div class="w-16 h-16 gym-orange-bg rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7m0 0v-7l9 7v-7m-9 7h18"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold gym-heading mb-3">Mind & Body</h3>
                    <p class="gym-subheading mb-4">
                        Yoga, Pilates, and meditation for flexibility and mental wellness
                    </p>
                    <div class="space-y-2 gym-subheading">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            60-75 minutes
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gym-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            Relaxing pace
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gym-orange-bg">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to Join a Class?</h2>
        <p class="text-xl text-white/90 mb-8">
            Sign up today and get your first week free with any membership plan
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="/abonnements" class="gym-btn-primary">
                Get Membership
            </a>
            <a href="/contact" class="gym-btn-secondary">
                Try Free Class
            </a>
        </div>
    </div>
</section>
@endsection
