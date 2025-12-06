<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorites extends Model
{
    protected $table = 'favorites';
    protected $primaryKey = 'favorite_id';

    protected $fillable = [
        'user_id',
        'dish_id'
    ];
}
