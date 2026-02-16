@extends('layouts.admin')

@section('header', 'Admin Profile')

@section('content')
<!-- Admin Information Card -->
<div class="admin-panel animate-fade-in-up mb-6">
    <div class="admin-panel-header">
        <span>Admin Information</span>
    </div>
    <div class="admin-panel-content">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-white font-medium">{{ $admin->name }}</span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span class="text-white font-medium">{{ $admin->email }}</span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Role</label>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-white font-medium">Admin</span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Member Since</label>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gym-orange mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-white font-medium">{{ $admin->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Members Created -->
    <div class="admin-panel animate-fade-in-up animate-delay-100">
        <div class="admin-panel-content">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Members Created</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['members_created'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Total members added</p>
                </div>
                <div class="p-3 bg-blue-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscriptions Approved -->
    <div class="admin-panel animate-fade-in-up animate-delay-200">
        <div class="admin-panel-content">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Subscriptions Approved</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['subscriptions_approved'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Total approved</p>
                </div>
                <div class="p-3 bg-green-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Processed -->
    <div class="admin-panel animate-fade-in-up animate-delay-300">
        <div class="admin-panel-content">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Payments Processed</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['payments_processed'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Total transactions</p>
                </div>
                <div class="p-3 bg-purple-500/20 rounded-lg">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4 4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="admin-panel animate-fade-in-up animate-delay-400">
        <div class="admin-panel-content">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Total Revenue</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_revenue'], 0, '.', ' ') }} DH</p>
                    <p class="text-xs text-gray-500 mt-1">Generated by your actions</p>
                </div>
                <div class="p-3 bg-gym-orange/20 rounded-lg">
                    <svg class="w-8 h-8 text-gym-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2m0 8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Members -->
    @if($recentMembers->count() > 0)
        <div class="admin-panel animate-fade-in-up animate-delay-500">
            <div class="admin-panel-header">
                <span>Recent Members Added</span>
            </div>
            <div class="admin-panel-content">
                <div class="space-y-3">
                    @foreach($recentMembers as $member)
                        <div class="flex items-center justify-between p-3 bg-gym-gray/50 rounded-lg">
                            <div class="flex items-center">
                                <div>
                                    <p class="text-white font-medium text-sm">{{ $member->name }}</p>
                                    <p class="text-gray-400 text-xs">{{ $member->email }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">{{ $member->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Subscriptions -->
    @if($recentSubscriptions->count() > 0)
        <div class="admin-panel animate-fade-in-up animate-delay-600">
            <div class="admin-panel-header">
                <span>Recent Subscriptions Approved</span>
            </div>
            <div class="admin-panel-content">
                <div class="space-y-3">
                    @foreach($recentSubscriptions as $subscription)
                        <div class="flex items-center justify-between p-3 bg-gym-gray/50 rounded-lg">
                            <div>
                                <p class="text-white font-medium text-sm">{{ $subscription->user->name }}</p>
                                <p class="text-gray-400 text-xs">{{ $subscription->abonnement->name }}</p>
                            </div>
                            <span class="text-xs text-green-400">{{ $subscription->decided_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Payments -->
    @if($recentPayments->count() > 0)
        <div class="admin-panel animate-fade-in-up animate-delay-700">
            <div class="admin-panel-header">
                <span>Recent Payments Processed</span>
            </div>
            <div class="admin-panel-content">
                <div class="space-y-3">
                    @foreach($recentPayments as $payment)
                        <div class="flex items-center justify-between p-3 bg-gym-gray/50 rounded-lg">
                            <div>
                                <p class="text-white font-medium text-sm">{{ $payment->user->name }}</p>
                                <p class="text-gym-orange text-xs font-semibold">{{ number_format($payment->amount, 0, '.', ' ') }} DH</p>
                            </div>
                            <span class="text-xs text-blue-400">{{ $payment->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
