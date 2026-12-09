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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Links to the user who bought it
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->decimal('total_price', 10, 2);
            
            // Status workflow management
            $table->string('status')->default('pending_payment'); 
            // e.g., 'pending_verification', 'processing', 'completed', 'rejected'
            
            // Prescription handling
            $table->string('prescription_file')->nullable(); // File path to private storage
            $table->foreignId('verified_by')->nullable()->constrained('users'); // Pharmacist user ID
            $table->text('rejection_reason')->nullable();    // Why a pharmacist denied the order
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::dropIfExists('orders');
    }
};
