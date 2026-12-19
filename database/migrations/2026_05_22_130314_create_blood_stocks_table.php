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
        Schema::create('blood_stocks', function (Blueprint $table) {
            $table->id();
            
            // --- THE CRITICAL COLUMNS FOR TRACKING STOCK ---
            
            // 1. Foreign Key: Links this stock record directly to a specific hospital's unique ID
            $table->foreignId('hospital_id')->constrained('hospitals')->onDelete('cascade');
            
            // 2. The Blood Group Classification (e.g., A+, O-, AB+)
            $table->string('blood_type'); 
            
            // 3. The current quantity of available blood bags on the shelf
            $table->integer('bags_available')->default(0); 
            
            // -----------------------------------------------
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_stocks');
    }
};