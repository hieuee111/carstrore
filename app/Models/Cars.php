<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cars extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'brand_id',
        'category_id',
        'year',
        'price',
        'sale_price',
        'image',
        'color_id',
        'availability',
        'descriptions'
    ];

    public $timestamps = false;

    public function color()
    {
        return $this->belongsTo(Colors::class, 'color_id');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }
    public function reviews()
    {
        return $this->hasMany(Reviews::class, 'car_id');
    }
    public function inventory()
    {
        return $this->hasOne(Inventory::class, 'car_id');
    }
}
