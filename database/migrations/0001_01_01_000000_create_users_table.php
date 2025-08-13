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
    // Tabel Users
    Schema::create('users', function (Blueprint $table) {
        $table->uuid('id')->primary();                      // Primary key UUID
        $table->string('unique_id')->unique();              // Unique User ID (kode internal)
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->rememberToken();
        $table->timestamps();

        // Tambahan login & keamanan
        $table->timestamp('last_login_at')->nullable();     // Login terakhir
        $table->ipAddress('last_login_ip')->nullable();     // IP login terakhir
        $table->string('user_agent')->nullable();           // Browser/device
        $table->timestamp('change_password_at')->nullable();// Password terakhir diganti

        // Role & status
        $table->string('role')->default('user');            // Contoh: admin, user
        $table->boolean('status')->default(true); 
        
         $table->decimal('saldo', 15, 2)->default(0);// 1 aktif, 0 nonaktif
    });

    // Tabel untuk reset password
    Schema::create('password_reset_tokens', function (Blueprint $table) {
        $table->string('email')->primary();
        $table->string('token');
        $table->timestamp('created_at')->nullable();
    });

    // Tabel Sessions (pakai UUID user_id)
    Schema::create('sessions', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->uuid('user_id')->nullable()->index(); // UUID bukan foreignId biasa
        $table->string('ip_address', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->longText('payload');
        $table->integer('last_activity')->index();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
