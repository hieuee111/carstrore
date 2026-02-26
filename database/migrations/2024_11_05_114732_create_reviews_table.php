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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();              // auto-increment ID cho đánh giá
            $table->unsignedBigInteger('car_id')->nullable(false);
            $table->foreign('car_id')->references('id')->on('cars');
            $table->unsignedBigInteger('customer_id')->nullable(false);
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->integer('rating')->unsigned()->checkBetween(1, 5);         // Đánh giá (1 đến 5)
            $table->text('comment');          // Nội dung đánh giá
            $table->date('review_date')->useCurrent();         // Ngày đánh giá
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
        Schema::dropIfExists('reviews');
    }
};
