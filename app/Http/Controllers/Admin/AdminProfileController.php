<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SubscriptionRequest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    /**
     * Display admin's profile with statistics.
     */
    public function index(Request $request): View
    {
        $admin = $request->user();
        
        // Admin Statistics
        $stats = [
            'members_created' => User::where('created_by_admin_id', $admin->id)->count(),
            'subscriptions_approved' => SubscriptionRequest::where('approved_by_admin_id', $admin->id)
                ->where('status', 'accepted')->count(),
            'payments_processed' => Payment::where('processed_by_admin_id', $admin->id)->count(),
            'total_revenue' => Payment::where('processed_by_admin_id', $admin->id)
                ->sum('amount'),
        ];

        // Get recent activities
        $recentMembers = User::where('created_by_admin_id', $admin->id)
            ->latest()
            ->take(5)
            ->get();

        $recentSubscriptions = SubscriptionRequest::where('approved_by_admin_id', $admin->id)
            ->with(['user', 'abonnement'])
            ->latest('decided_at')
            ->take(5)
            ->get();

        $recentPayments = Payment::where('processed_by_admin_id', $admin->id)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.profile', compact(
            'admin',
            'stats',
            'recentMembers',
            'recentSubscriptions',
            'recentPayments'
        ));
    }
}
