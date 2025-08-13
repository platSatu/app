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
        Schema::create('category_packages', function (Blueprint $table) {
            $table->uuid('id')->primary();  // UUID sebagai primary key
            $table->uuid('user_id');         // user_id juga UUID, sesuaikan jika user pakai UUID juga
            $table->string('name');
            $table->string('status');
            $table->string('slug')->unique();
            $table->timestamps();

            // Foreign key user_id ke tabel users, jika user id juga UUID
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_packages');
    }
};
