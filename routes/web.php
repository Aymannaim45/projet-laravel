<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SubscriptionRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\AbonnementController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\SubscriptionRequestController as AdminSubscriptionRequestController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;

// Public routes (with admin redirect)
Route::middleware('redirect.admin.from.public')->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::get('/services', function () {
        return view('services');
    })->name('services');

    // Service detail pages
    Route::get('/services/schedule', function () {
        return view('services.schedule');
    })->name('services.schedule');

    Route::get('/abonnements', function () {
        $abonnements = \App\Models\Abonnement::where('is_active', true)->orderBy('price')->get();
        return view('abonnements', compact('abonnements'));
    })->name('abonnements');

    Route::get('/contact', function () {
        return view('contact');
    })->name('contact');

    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile')->middleware(['auth', 'redirect.admin.from.public']);

// User subscription request routes
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/abonnements/{abonnement}/choose', [SubscriptionRequestController::class, 'choose'])->name('abonnements.choose');
});

// Auth routes (Breeze)
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth', 'admin.only'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
    
    // Members CRUD
    Route::resource('members', MemberController::class);
    
    // Abonnements CRUD
    Route::resource('abonnements', AbonnementController::class);
    
    // Payments
    Route::resource('payments', PaymentController::class);
    Route::get('/payments/export/pdf', [PaymentController::class, 'exportPdf'])->name('payments.exportPdf');
    Route::get('/payments/export/excel', [PaymentController::class, 'exportExcel'])->name('payments.exportExcel');
    
    // Contact Messages
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{id}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{id}/mark-read', [ContactMessageController::class, 'markRead'])->name('messages.markRead');
    Route::post('/messages/mark-all-read', [ContactMessageController::class, 'markAllRead'])->name('messages.markAllRead');
    Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    
    // Subscription Requests
    Route::get('/subscription-requests', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'index'])->name('subscription-requests.index');
    Route::post('/subscription-requests/approve-all', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'approveAll'])->name('subscription-requests.approve-all');
    Route::post('/subscription-requests/{id}/accept', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'accept'])->name('subscription-requests.accept');
    Route::post('/subscription-requests/{id}/reject', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'reject'])->name('subscription-requests.reject');
    Route::post('/subscription-requests/{id}/cancel', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'cancel'])->name('subscription-requests.cancel');
    Route::delete('/subscription-requests/{id}', [\App\Http\Controllers\Admin\AdminSubscriptionRequestController::class, 'destroy'])->name('subscription-requests.destroy');
});

Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/debug-status', function () {
        $user = \App\Models\User::find(1);
        
        if ($user) {
            echo "Current status: " . $user->status . "\n";
            echo "Status type: " . gettype($user->status) . "\n";
            
            // Test update
            $user->status = 'inactive';
            $user->save();
            
            echo "Updated status: " . $user->status . "\n";
            
            // Refresh from database
            $user->refresh();
            echo "Status after refresh: " . $user->status . "\n";
            
            return "Status updated successfully";
        }
        
        return "User not found";
    });
});
