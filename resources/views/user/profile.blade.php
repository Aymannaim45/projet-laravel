@extends('layouts.public')

@section('title', 'Profile - Gym')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-500/20 border border-green-500/30 text-green-400 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-500/20 border border-red-500/30 text-red-400 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="gym-card shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-700">
            <h1 class="text-2xl font-bold text-white">Profile</h1>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User Information -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Account Information</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Name</label>
                            <p class="mt-1 text-sm text-white">{{ $user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Email</label>
                            <p class="mt-1 text-sm text-white">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Role</label>
                            <p class="mt-1 text-sm text-white">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($user->role === 'admin') bg-purple-500/20 text-purple-400 border border-purple-500/30
                                    @else bg-blue-500/20 text-blue-400 border border-blue-500/30 @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Member Since</label>
                            <p class="mt-1 text-sm text-white">{{ $user->created_at->format('F j, Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Subscription Status -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Subscription Status</h3>
                    
                    @if($latestRequest)
                        <div class="gym-card border border-gray-700 rounded-lg p-4">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Plan</label>
                                    <p class="mt-1 text-sm text-white font-medium">{{ $latestRequest->abonnement->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Price & Duration</label>
                                    <p class="mt-1 text-sm text-white">
                                        @moneyMad($latestRequest->abonnement->price) / {{ $latestRequest->abonnement->duration_days }} days
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Status</label>
                                    <div class="mt-1">
                                        @if($latestRequest->status === 'pending')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                                                Pending
                                            </span>
                                        @elseif($latestRequest->status === 'accepted')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-400 border border-green-500/30">
                                                Accepted
                                            </span>
                                        @elseif($latestRequest->status === 'cancelled')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-500/20 text-gray-400 border border-gray-500/30">
                                                Cancelled
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                                                Rejected
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Requested Date</label>
                                    <p class="mt-1 text-sm text-white">{{ $latestRequest->created_at->format('F j, Y H:i') }}</p>
                                </div>
                                @if($latestRequest->status === 'accepted' && $latestRequest->decided_at)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400">Accepted Date</label>
                                        <p class="mt-1 text-sm text-white">{{ $latestRequest->decided_at->format('F j, Y H:i') }}</p>
                                    </div>
                                    <div class="mt-2">
                                        <strong class="text-white">Time Remaining:</strong>

                                        @if($remainingDays !== null && $remainingDays > 0)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-400 border border-green-500/30">
                                                    {{ $remainingDays }} days remaining
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                                                    Subscription expired
                                                </span>
                                            @endif
                                    </div>
                                @endif
                                @if($latestRequest->status === 'cancelled' && $latestRequest->cancelled_at)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400">Cancelled Date</label>
                                        <p class="mt-1 text-sm text-white">{{ $latestRequest->cancelled_at->format('F j, Y H:i') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="gym-card border border-gray-700 rounded-lg p-4">
                            <p class="text-gray-400 text-center">No subscription request yet.</p>
                            <p class="text-sm text-gray-500 text-center mt-2">
                                <a href="{{ route('abonnements') }}" class="text-gym-orange hover:text-gym-orange-dark">Go to Abonnements to choose a plan.</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
