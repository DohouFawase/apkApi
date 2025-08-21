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
        Schema::create('secure_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('transaction_id');
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade')->unique();
            $table->uuid('notary_id')->nullable();
            $table->foreign('notary_id')->references('id')->on('notaries')->onDelete('set null');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('platform_fees', 15, 2);
            $table->decimal('escrow_amount', 15, 2)->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secure_transactions');
    }
};
