<?php

namespace App\Models;

use Faker\Guesser\Name;
use Illuminate\Database\Eloquent\Model;

class Dishes extends Model
{
    protected $table = 'dishes';
    protected $primaryKey = 'dish_id';
    protected $fillable = [
    ]; 
    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}