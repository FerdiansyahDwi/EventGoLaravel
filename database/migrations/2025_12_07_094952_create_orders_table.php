<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->unsignedBigInteger('event_id');

            // Detail Pemesan
            $table->string('buyer_name');
            $table->string('buyer_email');

            // Detail Transaksi
            $table->integer('quantity');
            $table->double('total_price');

            $table->string('status')->default('paid');
            $table->timestamps();

            // Relasi (Foreign Key)
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
