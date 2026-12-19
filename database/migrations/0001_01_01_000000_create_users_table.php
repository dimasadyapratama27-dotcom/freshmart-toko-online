<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menggantikan migration users bawaan Laravel (nama file sengaja sama).
 * Berisi tabel users (4 role: admin, driver, mitra_pertanian, konsumen),
 * password_reset_tokens, dan sessions.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('konsumen');   // admin | driver | mitra_pertanian | konsumen
            $table->boolean('active')->default(true);
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->string('vehicle')->nullable();          // khusus driver
            $table->string('plate')->nullable();            // khusus driver
            $table->string('org_name')->nullable();
            $table->text('org_address')->nullable();
            $table->text('org_desc')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
