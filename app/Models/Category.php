<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $fillable = [
        'category_name',
        'mytypeid',
    ];
    
    public function dishes(){
        return $this->hasMany(Dishes::class);// mối quan hệ 1-n với bảng dishes
    }

    public function meal_types(){
        return $this->belongsTo(MealType::class, 'mytypeid', 'id'); // mối quan hệ n-1 với bảng meal_types
    }

    
}