<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('coin_package_id')->constrained('coin_packages');
            $table->string('order_code', 100)->unique();
            $table->string('package_name_snapshot', 100);
            $table->unsignedBigInteger('coin_amount');
            $table->unsignedBigInteger('amount');
            $table->char('currency', 3);
            $table->string('payment_provider', 50);
            $table->string('provider_transaction_id', 150)->nullable();
            $table->string('status', 20);
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_orders');
    }
};
