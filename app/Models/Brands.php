<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'descriptions'];
    public $timestamps = false;
    public function car()
    {
        return $this->hasMany(Cars::class, 'brand_id');
    }
}
