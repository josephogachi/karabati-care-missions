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
    Schema::create('donations', function (Blueprint $table) {
        $table->id();
        // Nullable because a user might donate anonymously without an account
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        
        // Nullable because they might donate to the general charity, not a specific project
        $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
        
        $table->decimal('amount', 10, 2);
        $table->string('currency')->default('KES'); // Defaulting to Kenyan Shillings for M-Pesa
        $table->string('payment_method'); // e.g., 'mpesa', 'stripe', 'paypal'
        $table->string('transaction_reference')->unique()->nullable(); // M-Pesa receipt number or Stripe ID
        $table->string('status')->default('pending'); // 'pending', 'completed', 'failed'
        $table->boolean('is_recurring')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
