<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_deposits', function (Blueprint $table) {
            $table->uuid('id')->primary(); // UUID sebagai primary key

            $table->uuid('user_id'); // ✅ disamakan dengan users.id

            $table->decimal('amount', 15, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->string('order_id')->unique();
            $table->string('payment_status')->default('pending');
            $table->string('transaction_type'); // 'kredit' atau 'debit'
            $table->dateTime('transaction_date');
            $table->string('transaction_id')->nullable();

            $table->decimal('kredit', 15, 2)->default(0);
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('saldo', 15, 2)->default(0);

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_deposits');
    }
};
