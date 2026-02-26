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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();            // auto-increment ID cho chi tiết đơn hàng
            $table->unsignedBigInteger('order_id')->nullable(false);
            $table->unsignedBigInteger('car_id')->nullable(false);
            $table->foreign('order_id')->references('id')->on('orders');
            $table->foreign('car_id')->references('id')->on('cars');
            $table->integer('quantity');              // Số lượng xe trong đơn hàng
            $table->decimal('unit_price', 18, 2);     // Giá mỗi chiếc xe
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_details');
    }
};
