<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    protected $fillable = ['car_id', 'quantity'];
    public $timestamps = false;
    public function car()
    {
        return $this->belongsTo(Cars::class, 'car_id');
    }
    
}
