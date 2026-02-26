<?php

namespace Database\Factories;

use App\Models\Cars;
use App\Models\Order_details;
use App\Models\Orders;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\order_details>
 */
class OrderDetailsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Order_details::class;

    public function definition()
    {
        return [
            'order_id' => Orders::factory(),  // Liên kết với một đơn hàng giả
            'car_id' => Cars::factory(),      // Liên kết với một xe giả
            'quantity' => $this->faker->numberBetween(1, 10),  // Số lượng xe trong đơn hàng
            'unit_price' => $this->faker->decimal(10, 2),       // Giá mỗi chiếc xe
        ];
    }
}
