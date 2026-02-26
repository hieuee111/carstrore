<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'payment_date', 'payment_method', 'amount', 'status'];
    public $timestamps = false;
    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }

}
