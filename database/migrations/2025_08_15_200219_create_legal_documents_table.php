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
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('secure_transaction_id');
            $table->foreign('secure_transaction_id')->references('id')->on('secure_transactions')->onDelete('cascade');
            $table->uuid('uploaded_by_user_id');
            $table->foreign('uploaded_by_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('document_type');
            $table->string('url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
