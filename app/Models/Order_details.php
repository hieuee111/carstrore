<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_details extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'car_id', 'quantity', 'unit_price'];
    public $timestamps = false;
    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }
    public function car()
    {
        return $this->belongsTo(Cars::class, 'car_id');
    }
}
