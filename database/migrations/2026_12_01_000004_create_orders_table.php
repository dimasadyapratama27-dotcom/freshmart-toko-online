<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->text('address');
            $table->text('note')->nullable();
            $table->string('shipping_method')->default('reguler');
            $table->string('payment');
            $table->string('payment_status')->default('unpaid');   // unpaid | paid | failed
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('shipping')->default(0);
            $table->unsignedInteger('discount')->default(0);
            $table->string('promo_code')->nullable();
            $table->unsignedInteger('total');
            $table->string('status')->default('menunggu');        // menunggu | diproses | dikirim | selesai | dibatalkan
            $table->string('courier')->nullable();
            $table->string('tracking_no')->nullable();
            $table->unsignedBigInteger('pickup_driver_id')->nullable()->index();
            $table->unsignedBigInteger('driver_id')->nullable()->index();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->dateTime('ready_at')->nullable();      // barang siap dijemput (ditandai mitra)
            $table->dateTime('pickup_at')->nullable();
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->dateTime('expires_at')->nullable();    // batas waktu bayar
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
