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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
             // Links back to the medicine
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade'); 
            $table->string('batch_number');     // Unique identifier for the manufactured batch
            $table->integer('quantity');        // Available stock in this specific batch
            $table->date('expiry_date');        // Medication expiration date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
