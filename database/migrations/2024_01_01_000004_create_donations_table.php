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
            $table->string('donation_id')->unique(); // Public facing ID
            $table->foreignId('campaign_id')->constrained('campaigns');
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->boolean('is_anonymous')->default(false);
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable(); // stripe, paypal, etc.
            $table->string('payment_id')->nullable(); // External payment ID
            $table->json('payment_metadata')->nullable(); // Store payment gateway response
            $table->timestamp('processed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->decimal('fee_amount', 10, 2)->nullable(); // Payment processing fee
            $table->decimal('net_amount', 10, 2)->nullable(); // Amount after fees
            $table->timestamps();
            
            $table->index(['campaign_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['status', 'processed_at']);
            $table->index('donation_id');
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
