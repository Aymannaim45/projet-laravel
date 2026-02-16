<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionRequest;
use App\Models\Abonnement;
use App\Models\Payment;
use App\Models\User;
use App\Constants\PaymentStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AdminSubscriptionRequestController extends Controller
{
    /**
     * Display a listing of subscription requests.
     */
    public function index(Request $request): View
    {
        $query = SubscriptionRequest::with(['user', 'abonnement'])
            ->latest();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('abonnement', function ($abonnementQuery) use ($search) {
                    $abonnementQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $requests = $query->paginate(10);

        return view('admin.subscription-requests.index', compact('requests'));
    }

    /**
     * Accept a subscription request.
     */
    public function accept(Request $request, int $id): RedirectResponse
    {
        $subscriptionRequest = SubscriptionRequest::findOrFail($id);
        
        // Update subscription request status with admin tracking
        $subscriptionRequest->update([
            'status' => 'accepted',
            'decided_at' => now(),
            'approved_by_admin_id' => auth()->id(),
        ]);

        // Create or update user's subscription
        $user = $subscriptionRequest->user;
        $abonnement = $subscriptionRequest->abonnement;

        // Update user status if needed
        if ($user->status !== 'active') {
            $user->update(['status' => 'active']);
        }

        // Create subscription record if it doesn't exist
        $existingSubscription = $user->abonnements()
            ->where('abonnement_id', $abonnement->id)
            ->first();

        if (!$existingSubscription) {
            $user->abonnements()->attach($abonnement->id);
        }

        // Create payment record for accepted subscription
        $existingPayment = Payment::where('user_id', $user->id)
            ->where('abonnement_id', $abonnement->id)
            ->where('subscription_request_id', $subscriptionRequest->id)
            ->first();

        if (!$existingPayment) {
            Payment::create([
                'user_id' => $user->id,
                'abonnement_id' => $abonnement->id,
                'subscription_request_id' => $subscriptionRequest->id,
                'amount' => $abonnement->price,
                'payment_method' => 'subscription',
                'status' => PaymentStatus::PAID,
                'payment_date' => now(),
                'processed_by_admin_id' => auth()->id(),
                'notes' => 'Payment created automatically for accepted subscription request #' . $subscriptionRequest->id,
            ]);
        }

        return redirect()
            ->route('admin.subscription-requests.index')
            ->with('success', 'Demande d\'abonnement acceptée avec succès. L\'utilisateur a été activé et le paiement a été enregistré.');
    }

    /**
     * Approve all pending subscription requests.
     */
    public function approveAll(Request $request): RedirectResponse
    {
        $pendingRequests = SubscriptionRequest::where('status', 'pending')->get();

        if ($pendingRequests->isEmpty()) {
            return redirect()
                ->route('admin.subscription-requests.index')
                ->with('info', 'No pending subscription requests found.');
        }

        try {
            DB::beginTransaction();

            $approvedCount = 0;
            foreach ($pendingRequests as $subscriptionRequest) {
                // Update subscription request status with admin tracking
                $subscriptionRequest->update([
                    'status' => 'accepted',
                    'decided_at' => now(),
                    'approved_by_admin_id' => auth()->id(),
                ]);

                // Create or update user's subscription
                $user = $subscriptionRequest->user;
                $abonnement = $subscriptionRequest->abonnement;

                // Update user status if needed
                if ($user->status !== 'active') {
                    $user->update(['status' => 'active']);
                }

                // Create subscription record if it doesn't exist
                $existingSubscription = $user->abonnements()
                    ->where('abonnement_id', $abonnement->id)
                    ->first();

                if (!$existingSubscription) {
                    $user->abonnements()->attach($abonnement->id);
                }

                // Create payment record for accepted subscription
                $existingPayment = Payment::where('user_id', $user->id)
                    ->where('abonnement_id', $abonnement->id)
                    ->where('subscription_request_id', $subscriptionRequest->id)
                    ->first();

                if (!$existingPayment) {
                    Payment::create([
                        'user_id' => $user->id,
                        'abonnement_id' => $abonnement->id,
                        'subscription_request_id' => $subscriptionRequest->id,
                        'amount' => $abonnement->price,
                        'payment_method' => 'subscription',
                        'status' => PaymentStatus::PAID,
                        'payment_date' => now(),
                        'processed_by_admin_id' => auth()->id(),
                        'notes' => 'Payment created automatically for accepted subscription request #' . $subscriptionRequest->id,
                    ]);
                }

                $approvedCount++;
            }

            DB::commit();

            return redirect()
                ->route('admin.subscription-requests.index')
                ->with('success', "All pending subscription requests have been approved successfully. {$approvedCount} requests processed.");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('admin.subscription-requests.index')
                ->with('error', 'Error approving subscription requests: ' . $e->getMessage());
        }
    }

    /**
     * Reject a subscription request.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $subscriptionRequest = SubscriptionRequest::findOrFail($id);
        
        // Delete the request completely
        $subscriptionRequest->delete();

        return redirect()
            ->route('admin.subscription-requests.index')
            ->with('error', 'Demande d\'abonnement rejetée et supprimée.');
    }

    /**
     * Cancel a subscription request.
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $subscriptionRequest = SubscriptionRequest::findOrFail($id);
        
        // Update subscription request status
        $subscriptionRequest->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('info', 'Demande d\'abonnement annulée.');
    }

    /**
     * Delete an approved subscription request.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $subscriptionRequest = SubscriptionRequest::findOrFail($id);
        
        // Only allow deletion of accepted requests
        if ($subscriptionRequest->status !== 'accepted') {
            return redirect()
                ->back()
                ->with('error', 'Seules les demandes acceptées peuvent être supprimées.');
        }
        
        $subscriptionRequest->delete();

        return redirect()
            ->route('admin.subscription-requests.index')
            ->with('success', 'Demande d\'abonnement supprimée avec succès.');
    }
}
