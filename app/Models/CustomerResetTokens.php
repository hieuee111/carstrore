<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerResetTokens extends Model
{
    use HasFactory;
    protected $fillable = ['email', 'token'];

    public function customer(){
        return $this->hasOne(Customers::class, 'email', 'email');
    }

    public function scopeCheckToken($query, $token){
        return $query->where('token', $token)->firstOrFail();
    }
}
