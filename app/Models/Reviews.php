<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reviews extends Model
{
    use HasFactory;
    protected $fillable = ['car_id', 'customer_id', 'rating', 'comment', 'review_date'];
    public $timestamps = false;
    public function car()
    {
        return $this->belongsTo(Cars::class, 'car_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }
}
