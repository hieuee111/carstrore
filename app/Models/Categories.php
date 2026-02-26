<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'status', 'descriptions'];
    public $timestamps = false;

    public function getStatusLabelAttribute()
    {
        return $this->status ? 'Còn hàng' : 'Hết hàng';
    }

    public function category(){
        return $this->hasMany(Cars::class, 'category_id');
    }
}
