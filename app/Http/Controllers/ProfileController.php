<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        
        // Redirect admins to admin profile
        if ($user->role === 'admin') {
            return redirect()->route('admin.profile');
        }
        
        // Get the latest subscription request for the user
        $latestRequest = \App\Models\SubscriptionRequest::where('user_id', $user->id)
            ->with('abonnement')
            ->orderBy('created_at', 'desc')
            ->first();

        $remainingDays = null;

        if ($latestRequest && $latestRequest->decided_at && $latestRequest->abonnement->duration_days) {
            $endDate = Carbon::parse($latestRequest->decided_at)
                ->addDays((int) $latestRequest->abonnement->duration_days)
                ->startOfDay();

            $today = now()->startOfDay();

            $remainingDays = (int) $today->diffInDays($endDate, false);
        }

        return view('user.profile', [
            'user' => $user,
            'latestRequest' => $latestRequest,
            'remainingDays' => $remainingDays,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
