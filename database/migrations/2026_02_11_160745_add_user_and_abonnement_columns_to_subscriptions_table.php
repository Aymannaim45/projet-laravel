<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('abonnement_id')->constrained()->onDelete('cascade');
            
            // Add indexes for better performance
            $table->index(['user_id', 'abonnement_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'abonnement_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['abonnement_id']);
            $table->dropColumn(['user_id', 'abonnement_id']);
        });
    }
};
