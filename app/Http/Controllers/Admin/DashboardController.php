<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use App\Models\ContactMessage;
use App\Models\SubscriptionRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalMembers = User::where('role', 'user')->count();
        $totalAbonnements = Abonnement::count();
        $totalRevenue = SubscriptionRequest::where('status', 'accepted')
            ->with('abonnement')
            ->get()
            ->sum(function ($request) {
                return $request->abonnement->price ?? 0;
            });
        
        // Latest data
        $latestMessages = ContactMessage::latest()->limit(5)->get();
        $latestAbonnements = Abonnement::latest()->limit(5)->get();
        $latestMembers = User::where('role', 'user')->latest()->limit(5)->get();
        $latestPayments = SubscriptionRequest::where('status', 'accepted')
            ->with(['user', 'abonnement'])
            ->latest('decided_at')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalMembers',
            'totalAbonnements', 
            'totalRevenue',
            'latestMessages',
            'latestAbonnements',
            'latestMembers',
            'latestPayments'
        ));
    }
}
