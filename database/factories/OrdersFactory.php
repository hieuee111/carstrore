<?php

namespace Database\Factories;

use App\Models\Customers;
use App\Models\Orders;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\orders>
 */
class OrdersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Orders::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,                  // Tạo tên khách hàng
            'email' => $this->faker->unique()->safeEmail,  // Tạo email giả
            'phone' => $this->faker->phoneNumber,          // Tạo số điện thoại giả
            'address' => $this->faker->address,            // Tạo địa chỉ giả
            'order_date' => $this->faker->dateTimeThisYear, // Ngày đơn hàng (năm nay)
            'customer_id' => Customers::factory(),          // Tạo khách hàng giả cho đơn hàng (sử dụng factory cho bảng `customers`)
        ];
    }
}
