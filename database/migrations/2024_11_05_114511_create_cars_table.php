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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->unsignedBigInteger('brand_id', false)->nullable(false);
            $table->unsignedBigInteger('category_id', false)->nullable(false);
            $table->integer('year');
            $table->decimal('price', 18, 2, true)->nullable(false);
            $table->decimal('sale_price', 18, 2, true)->nullable(false);
            $table->string('image')->nullable(true);
            $table->unsignedBigInteger('color_id', false)->nullable(false);
            $table->boolean('availability')->default(1);
            $table->text('descriptions')->nullable();
            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->foreign('color_id')->references('id')->on('colors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cars');
    }
};
