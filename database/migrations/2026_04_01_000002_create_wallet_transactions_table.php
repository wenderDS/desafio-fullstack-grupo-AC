<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('wallet_id')->constrained('wallets')->cascadeOnDelete();
            $table->string('direction', 16);
            $table->string('type', 32);
            $table->unsignedBigInteger('amount_cents');
            $table->bigInteger('balance_after_cents');
            $table->uuid('batch_id')->nullable()->index();
            $table->foreignId('related_transaction_id')->nullable()->constrained('wallet_transactions');
            $table->foreignId('reversal_of_id')->nullable()->constrained('wallet_transactions');
            $table->timestamp('reversed_at')->nullable();
            $table->foreignId('reversed_by_id')->nullable()->constrained('wallet_transactions');
            $table->string('description')->nullable();
            $table->foreignId('initiated_by_user_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
