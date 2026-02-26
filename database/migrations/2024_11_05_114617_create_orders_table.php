<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable(false);
            $table->string('email', 100)->nullable(false);
            $table->string('phone', 23)->nullable(false);
            $table->string('address', 255)->nullable(false);
            $table->timestamp('order_date')->useCurrent();
            $table->tinyInteger('status')->default(0);
            $table->string('order_note', 255)->nullable(true);
            $table->string('token', 50)->nullable(true);
            $table->unsignedBigInteger('customer_id')->nullable(false);
            $table->foreign('customer_id')->references('id')->on('customers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
