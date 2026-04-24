<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'status'];

    public function user_ratings(){
        return $this->hasMany(UserRating::class);
    }
}
