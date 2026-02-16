<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\User;

// Simple debug route to test status update
Route::get('/debug-status', function() {
    // Get first user
    $user = User::find(1);
    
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
