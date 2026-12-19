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
        Schema::table('dispatch_requests', function (Blueprint $table) {
            
            // 1. Safely add rider_id if it got missed
            if (!Schema::hasColumn('dispatch_requests', 'rider_id')) {
                $table->foreignId('rider_id')->nullable()->constrained('users')->onDelete('set null')->after('user_id');
            }
            
            // 2. Safely add delivery_address if it got missed
            if (!Schema::hasColumn('dispatch_requests', 'delivery_address')) {
                $table->string('delivery_address')->nullable()->after('quantity');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dispatch_requests', function (Blueprint $table) {
            
            if (Schema::hasColumn('dispatch_requests', 'rider_id')) {
                $table->dropForeign(['rider_id']);
                $table->dropColumn('rider_id');
            }
            
            if (Schema::hasColumn('dispatch_requests', 'delivery_address')) {
                $table->dropColumn('delivery_address');
            }
            
        });
    }
};