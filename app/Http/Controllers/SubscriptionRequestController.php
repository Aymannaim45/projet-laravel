<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionRequest;
use App\Models\Abonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionRequestController extends Controller
{
    public function choose(Request $request, Abonnement $abonnement)
    {
        // Validate user is authenticated and has user role
        if (!Auth::check() || Auth::user()->role !== 'user') {
            return redirect()->back()->with('error', 'Only regular users can choose subscription plans.');
        }

        $user = Auth::user();

        // Check if user already has an active subscription
        $hasActiveSubscription = SubscriptionRequest::where('user_id', $user->id)
            ->accepted()
            ->exists();

        if ($hasActiveSubscription) {
            return redirect()->back()->with('error', 'You already have an active subscription. Please contact admin to change it.');
        }

        // Check if user already has a pending request
        $hasPendingRequest = SubscriptionRequest::where('user_id', $user->id)
            ->pending()
            ->exists();

        if ($hasPendingRequest) {
            return redirect()->back()->with('error', 'You already have a pending subscription request. Please wait for approval.');
        }

        // Create the subscription request
        SubscriptionRequest::create([
            'user_id' => $user->id,
            'abonnement_id' => $abonnement->id,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return redirect()->route('profile')->with('success', 'Request sent to admin for approval!');
    }
}
