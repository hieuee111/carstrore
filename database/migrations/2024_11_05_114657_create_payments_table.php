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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();                 // auto-increment ID cho thanh toán
            $table->unsignedBigInteger('order_id')->nullable(false);
            $table->foreign('order_id')->references('id')->on('orders');
            $table->date('payment_date')->nullable();            // Ngày thanh toán
            $table->string('payment_method', 50)->nullable(false);    // Phương thức thanh toán (Tiền mặt, Chuyển khoản, Thẻ tín dụng)
            $table->decimal('amount', 18, 2)->nullable();        // Số tiền thanh toán
            $table->string('status', 50)->nullable();            // Trạng thái thanh toán (Đã thanh toán, Chưa thanh toán)
            //$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
