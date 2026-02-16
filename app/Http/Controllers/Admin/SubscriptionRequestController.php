<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;

class SubscriptionRequestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $requests = SubscriptionRequest::with(['user', 'abonnement'])
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('abonnement', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhere('status', 'like', "%{$search}%");
            })
            ->orderBy('status', 'asc') // pending first
            ->orderBy('requested_at', 'desc')
            ->paginate(15);

        return view('admin.subscription-requests.index', compact('requests', 'search'));
    }

    public function accept($id)
    {
        $request = SubscriptionRequest::findOrFail($id);
        
        // Check if user already has an accepted subscription
        $hasActiveSubscription = SubscriptionRequest::where('user_id', $request->user_id)
            ->where('status', 'accepted')
            ->where('id', '!=', $request->id)
            ->exists();

        if ($hasActiveSubscription) {
            return redirect()->back()->with('error', 'User already has an active subscription.');
        }

        $request->update([
            'status' => 'accepted',
            'decided_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Subscription request accepted successfully!');
    }

    public function reject($id)
    {
        $request = SubscriptionRequest::findOrFail($id);
        
        $request->update([
            'status' => 'rejected',
            'decided_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Subscription request rejected successfully!');
    }

    public function cancel($id)
    {
        $request = SubscriptionRequest::findOrFail($id);
        
        $request->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Subscription cancelled successfully!');
    }

    public function destroy($id)
    {
        $request = SubscriptionRequest::findOrFail($id);
        
        $request->delete();

        return redirect()->back()->with('success', 'Subscription request deleted successfully!');
    }
}
