@extends('layouts.public')

@section('title', 'Profile - Gym Naim')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Profile</h1>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ auth()->user()->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ auth()->user()->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Role</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if(auth()->user()->role === 'admin') bg-purple-100 text-purple-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Member Since</label>
                            <p class="mt-1 text-sm text-gray-900">{{ auth()->user()->created_at->format('F j, Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Subscription Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Subscription Information</h3>
                    
                    <!-- Current Subscription -->
                    @php
                        $currentSubscription = \App\Models\SubscriptionRequest::where('user_id', auth()->id())
                            ->where('status', 'accepted')
                            ->with('abonnement')
                            ->first();
                    @endphp
                    
                    @if($currentSubscription)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <h4 class="font-semibold text-green-800 mb-2">Current Subscription</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Plan:</span>
                                    <span class="font-medium">{{ $currentSubscription->abonnement->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Price:</span>
                                    <span class="font-medium">${{ number_format($currentSubscription->abonnement->price, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Duration:</span>
                                    <span class="font-medium">{{ $currentSubscription->abonnement->duration_days }} days</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Accepted:</span>
                                    <span class="font-medium">{{ $currentSubscription->decided_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Pending Request -->
                    @php
                        $pendingRequest = \App\Models\SubscriptionRequest::where('user_id', auth()->id())
                            ->where('status', 'pending')
                            ->with('abonnement')
                            ->first();
                    @endphp
                    
                    @if($pendingRequest)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-semibold text-yellow-800 mb-2">Pending Request</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Plan:</span>
                                    <span class="font-medium">{{ $pendingRequest->abonnement->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Price:</span>
                                    <span class="font-medium">${{ number_format($pendingRequest->abonnement->price, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Duration:</span>
                                    <span class="font-medium">{{ $pendingRequest->abonnement->duration_days }} days</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Requested:</span>
                                    <span class="font-medium">{{ $pendingRequest->requested_at->format('M j, Y H:i') }}</span>
                                </div>
                                <div class="mt-3">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending Approval
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(!$currentSubscription && !$pendingRequest)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <p class="text-gray-600 text-center">No subscription requests found.</p>
                            <p class="text-sm text-gray-500 text-center mt-2">
                                <a href="{{ route('abonnements') }}" class="text-blue-600 hover:text-blue-800">Browse available plans</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
