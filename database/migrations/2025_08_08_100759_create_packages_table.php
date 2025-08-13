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
        Schema::create('packages', function (Blueprint $table) {
            $table->uuid('id')->primary();                 // UUID sebagai primary key
            $table->uuid('user_id');                        // user_id, UUID juga (sesuaikan)
            $table->uuid('category_packages_id');          // foreign key ke category_packages (UUID)
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2);                // misal harga pakai decimal
            $table->string('code_vouchers')->nullable();
            $table->string('status');
            $table->string('slug')->unique();
            $table->integer('duration_days')->nullable();
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_packages_id')->references('id')->on('category_packages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
