<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;
    protected $appends = ['totalPrice'];
    protected $fillable = ['name', 'email', 'phone', 'address', 'customer_id', 'status', 'token'];
    public $timestamps = false;
    public function customer()
    {
        return $this->hasOne(Customers::class, 'id', 'customer_id');
    }
    public function details()
    {
        return $this->hasMany(Order_details::class, 'order_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(Payments::class, 'id', 'order_id');
    }

    public function getTotalPriceAttribute(){
        $t = 0;
        foreach($this->details as $c) {
            $t += $c->unit_price * $c->quantity;
        }

        return $t;
    }
}
